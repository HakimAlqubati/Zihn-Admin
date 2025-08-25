<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Helper: يحوّل أعمدة نصية إلى JSON بإنشاء أعمدة مؤقتة ثم نسخ البيانات ثم إعادة التسمية.
     *
     * @param string $table        اسم الجدول
     * @param array  $columns      الأعمدة المطلوب تحويلها بصيغة:
     *                             ['title' => 'string', 'excerpt' => 'string|null', 'content' => 'text|null']
     *                             النوع هنا فقط لإرشادك، لن يُستخدم فعليًا سوى لتحديد nullability.
     * @param array  $langs        اللغات المراد تعبئتها داخل JSON (مثلاً ['ar','en'])
     * @param string $fallbackLang عند الرجوع في down() أي لغة ننسخها للنصي؟
     */
    protected function upgradeColumnsToJson(string $table, array $columns, array $langs = ['ar','en'], string $fallbackLang = 'ar'): void
    {
        if (! Schema::hasTable($table)) {
            return;
        }

        // 1) أضف أعمدة JSON مؤقتة
        Schema::table($table, function (Blueprint $t) use ($columns) {
            foreach ($columns as $name => $type) {
                $nullable = str_contains(strtolower($type), 'null');
                $col = $t->json($name . '_tmp');
                if ($nullable) $col->nullable();
            }
        });

        // 2) انسخ البيانات القديمة إلى JSON: نضع نفس القيمة لكل اللغات لتفادي الفراغ
        DB::table($table)->select('id', ...array_keys($columns))
            ->orderBy('id')
            ->chunkById(100, function ($rows) use ($table, $columns, $langs) {
                foreach ($rows as $row) {
                    $payload = [];
                    foreach ($columns as $name => $_) {
                        $val = $row->{$name};
                        // ابنِ JSON باللغات المطلوبة: نفس القيمة لكل لغة (إن وُجدت قيمة)
                        $json = null;
                        if (!is_null($val)) {
                            $json = [];
                            foreach ($langs as $lg) {
                                $json[$lg] = (string) $val;
                            }
                        }
                        $payload[$name . '_tmp'] = $json ? json_encode($json, JSON_UNESCAPED_UNICODE) : null;
                    }

                    DB::table($table)->where('id', $row->id)->update($payload);
                }
            });

        // 3) احذف الأعمدة القديمة وأعد تسمية *_tmp إلى الأصلية
        Schema::table($table, function (Blueprint $t) use ($columns) {
            foreach ($columns as $name => $_) {
                if (Schema::hasColumn($t->getTable(), $name)) {
                    $t->dropColumn($name);
                }
            }
        });

        Schema::table($table, function (Blueprint $t) use ($columns) {
            foreach ($columns as $name => $_) {
                // renameColumn يحتاج doctrine/dbal
                $t->renameColumn($name . '_tmp', $name);
            }
        });
    }

    /**
     * Helper: يرجع JSON إلى نص (down) بأخذ قيمة لغة واحدة (fallback).
     */
    protected function downgradeColumnsFromJson(string $table, array $columns, string $fallbackLang = 'ar', string $fallbackIfMissing = 'en'): void
    {
        if (! Schema::hasTable($table)) {
            return;
        }

        // 1) أضف أعمدة نصية مؤقتة
        Schema::table($table, function (Blueprint $t) use ($columns) {
            foreach ($columns as $name => $type) {
                $nullable = str_contains(strtolower($type), 'null');
                // نختار طول مناسب للـ string. لو محتوى طويل جدًا، استخدم longText.
                $isLong = str_contains(strtolower($type), 'text');
                if ($isLong) {
                    $col = $t->longText($name . '_tmp');
                } else {
                    $col = $t->string($name . '_tmp', 1000);
                }
                if ($nullable) $col->nullable();
            }
        });

        // 2) انسخ من JSON إلى النص
        DB::table($table)->select('id', ...array_keys($columns))
            ->orderBy('id')
            ->chunkById(100, function ($rows) use ($table, $columns, $fallbackLang, $fallbackIfMissing) {
                foreach ($rows as $row) {
                    $payload = [];
                    foreach ($columns as $name => $_) {
                        $json = $row->{$name};
                        $val = null;
                        if (!is_null($json)) {
                            $arr = is_string($json) ? json_decode($json, true) : $json;
                            if (is_array($arr)) {
                                $val = $arr[$fallbackLang]
                                    ?? $arr[$fallbackIfMissing]
                                    ?? (reset($arr) ?: null);
                            }
                        }
                        $payload[$name . '_tmp'] = $val;
                    }
                    DB::table($table)->where('id', $row->id)->update($payload);
                }
            });

        // 3) احذف JSON وأعد تسمية المؤقت إلى الاسم الأصلي
        Schema::table($table, function (Blueprint $t) use ($columns) {
            foreach ($columns as $name => $_) {
                if (Schema::hasColumn($t->getTable(), $name)) {
                    $t->dropColumn($name);
                }
            }
        });

        Schema::table($table, function (Blueprint $t) use ($columns) {
            foreach ($columns as $name => $_) {
                $t->renameColumn($name . '_tmp', $name);
            }
        });
    }

    public function up(): void
    {
        // posts: title/excerpt/content/seo_title/seo_desc إلى JSON
        $this->upgradeColumnsToJson('posts', [
            'title'     => 'string',
            'excerpt'   => 'string|null',
            'content'   => 'text|null',
            'seo_title' => 'string|null',
            'seo_desc'  => 'string|null',
        ]);

        // testimonials: author_name/author_title/content إلى JSON
        $this->upgradeColumnsToJson('testimonials', [
            'author_name'  => 'string',
            'author_title' => 'string|null',
            'content'      => 'text',
        ]);

        // specialists: name/specialty/bio إلى JSON
        $this->upgradeColumnsToJson('specialists', [
            'name'      => 'string',
            'specialty' => 'string|null',
            'bio'       => 'text|null',
        ]);

        // (اختياري) categories: name إلى JSON
        if (Schema::hasTable('categories') && Schema::hasColumn('categories', 'name')) {
            $this->upgradeColumnsToJson('categories', [
                'name' => 'string',
            ]);
        }
    }

    public function down(): void
    {
        // عُد من JSON إلى نصي — نفضّل العربية كمرجع، ثم الإنجليزية
        $this->downgradeColumnsFromJson('posts', [
            'title'     => 'string',
            'excerpt'   => 'string|null',
            'content'   => 'text|null',
            'seo_title' => 'string|null',
            'seo_desc'  => 'string|null',
        ]);

        $this->downgradeColumnsFromJson('testimonials', [
            'author_name'  => 'string',
            'author_title' => 'string|null',
            'content'      => 'text',
        ]);

        $this->downgradeColumnsFromJson('specialists', [
            'name'      => 'string',
            'specialty' => 'string|null',
            'bio'       => 'text|null',
        ]);

        if (Schema::hasTable('categories') && Schema::hasColumn('categories', 'name')) {
            $this->downgradeColumnsFromJson('categories', [
                'name' => 'string',
            ]);
        }
    }
};
