<?php

namespace Database\Seeders;

use App\Enums\FrameworkDifficulty;
use App\Enums\FrameworkRelationshipType;
use App\Enums\FrameworkStatus;
use App\Enums\JourneyStatus;
use App\Models\Framework;
use App\Models\FrameworkCategory;
use App\Models\FrameworkRelationship;
use App\Models\Industry;
use App\Models\Journey;
use App\Models\Sector;
use App\Support\FrameworkCatalog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FrameworkCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedIndustries();
        $this->seedSectors();
        $this->seedCategories();
        $this->seedActiveFrameworks();
        $this->seedComingSoon();
        $this->seedRelationships();
        $this->seedJourneys();
    }

    private function seedIndustries(): void
    {
        $names = [
            'Retail', 'F&B', 'Teknologi', 'Pendidikan', 'Kesehatan', 'Manufaktur',
            'Jasa Profesional', 'Pertanian', 'Pariwisata', 'Otomotif', 'Logistik', 'Keuangan',
        ];

        foreach ($names as $index => $name) {
            Industry::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'sort_order' => $index + 1],
            );
        }
    }

    private function seedSectors(): void
    {
        foreach (FrameworkCatalog::sectors() as $sector) {
            Sector::query()->updateOrCreate(['slug' => $sector['slug']], $sector);
        }
    }

    private function seedCategories(): void
    {
        foreach (FrameworkCatalog::categories() as $category) {
            FrameworkCategory::query()->updateOrCreate(['slug' => $category['slug']], $category);
        }
    }

    private function seedActiveFrameworks(): void
    {
        foreach (FrameworkCatalog::activeFrameworks() as $definition) {
            $framework = $this->upsertFramework($definition, FrameworkStatus::Active);
            $this->syncCategories($framework, $definition['categories']);
            $this->syncAliases($framework, $definition['aliases'] ?? []);
            $this->syncVersion($framework, $definition['schema']);
            $this->syncContent($framework, $definition);
            $this->syncQuestions($framework, $definition);
            $this->syncTemplate($framework, $definition);
            $this->syncExamples($framework, $definition);
        }
    }

    private function seedComingSoon(): void
    {
        foreach (FrameworkCatalog::comingSoonFrameworks() as $definition) {
            $framework = $this->upsertFramework($definition, FrameworkStatus::ComingSoon);
            $this->syncCategories($framework, $definition['categories'] ?? []);
            $this->syncContent($framework, $definition);
        }
    }

    /**
     * @param  array<string, mixed>  $definition
     */
    private function upsertFramework(array $definition, FrameworkStatus $status): Framework
    {
        return Framework::query()->updateOrCreate(
            ['slug' => $definition['slug']],
            [
                'name' => $definition['name'],
                'short_description' => $definition['short_description'],
                'status' => $status,
                'difficulty' => FrameworkDifficulty::from($definition['difficulty'] ?? 'beginner'),
                'estimated_minutes' => $definition['estimated_minutes'] ?? 30,
                'renderer' => $definition['renderer'] ?? 'form',
                'icon' => $definition['icon'] ?? 'layout',
                'is_featured' => in_array($definition['slug'], ['swot', 'business-model-canvas', 'okr', 'smart-goals', 'five-why'], true),
                'current_version' => 1,
                'sort_order' => $definition['sort_order'] ?? 0,
                'published_at' => now(),
            ],
        );
    }

    /**
     * @param  list<string>  $slugs
     */
    private function syncCategories(Framework $framework, array $slugs): void
    {
        $ids = FrameworkCategory::query()->whereIn('slug', $slugs)->pluck('id');
        $framework->categories()->sync($ids);
    }

    /**
     * @param  list<string>  $aliases
     */
    private function syncAliases(Framework $framework, array $aliases): void
    {
        $framework->aliases()->delete();

        foreach ($aliases as $alias) {
            $framework->aliases()->create(['alias' => $alias]);
        }
    }

    /**
     * @param  array<string, mixed>  $schema
     */
    private function syncVersion(Framework $framework, array $schema): void
    {
        $framework->versions()->updateOrCreate(
            ['version' => 1],
            [
                'schema' => $schema,
                'renderer_config' => [
                    'renderer' => $schema['renderer'] ?? $framework->renderer,
                ],
                'change_notes' => 'Versi awal',
                'published_at' => now(),
            ],
        );
    }

    /**
     * @param  array<string, mixed>  $definition
     */
    private function syncContent(Framework $framework, array $definition): void
    {
        $name = $definition['name'];
        $short = $definition['short_description'];

        $framework->contents()->updateOrCreate(
            ['locale' => 'id'],
            [
                'overview' => $this->overview($name, $short),
                'problems_solved' => "Framework {$name} membantu pengguna menata pemikiran, menghindari keputusan yang hanya berdasarkan intuisi, dan menghasilkan dokumen yang dapat ditinjau ulang. {$short}",
                'when_to_use' => "Gunakan {$name} ketika Anda perlu kejelasan, prioritas, atau keputusan yang terdokumentasi. Cocok saat konteks bisnis sudah cukup diketahui dan hasilnya akan dipakai untuk langkah berikutnya.",
                'when_not_to_use' => "Jangan memaksakan {$name} jika data dasar belum ada, masalah belum terdefinisi, atau Anda hanya membutuhkan catatan singkat. Framework ini juga bukan pengganti analisis keuangan mendalam atau keputusan hukum.",
                'instructions' => "1. Tulis konteks bisnis dan tujuan pemakaian.\n2. Isi setiap bagian dengan pernyataan yang konkret.\n3. Tambahkan evidence jika klaimnya strategis.\n4. Tandai insight, keputusan, dan tindakan.\n5. Tinjau ulang atau bandingkan dengan dokumen sebelumnya.",
                'concepts' => [
                    ['term' => $name, 'definition' => $short],
                    ['term' => 'Evidence', 'definition' => 'Bukti singkat yang menopang pernyataan.'],
                    ['term' => 'Snapshot konteks', 'definition' => 'Salinan kondisi bisnis saat dokumen dibuat.'],
                ],
                'mistakes' => 'Kesalahan umum: mengisi terlalu umum, mencampur fakta dengan opini tanpa tanda, meniru contoh secara mentah, dan tidak menindaklanjuti hasil menjadi keputusan.',
                'tips' => 'Tuliskan pernyataan yang bisa diuji. Gunakan bahasa operasional. Batasi jumlah poin di setiap bagian agar prioritas tetap terlihat.',
                'limitations' => "{$name} tidak menghasilkan keputusan otomatis. Kualitas hasil bergantung pada kejujuran data, ketepatan konteks, dan disiplin meninjau ulang.",
                'use_cases' => [
                    'Menyusun arah bisnis untuk periode berikutnya',
                    'Membandingkan kondisi antar kuartal',
                    'Menyiapkan diskusi tim atau coaching',
                    'Menghubungkan hasil ke action plan',
                ],
                'references' => [],
            ],
        );
    }

    /**
     * @param  array<string, mixed>  $definition
     */
    private function syncQuestions(Framework $framework, array $definition): void
    {
        $framework->questions()->delete();
        $order = 1;

        foreach ($definition['schema']['sections'] ?? [] as $section) {
            $label = $section['label'] ?? $section['key'];
            $framework->questions()->create([
                'section_key' => $section['key'],
                'question' => "Apa bukti konkret untuk {$label}?",
                'help_text' => 'Tulis pernyataan yang bisa diamati, bukan slogan.',
                'sort_order' => $order++,
            ]);
            $framework->questions()->create([
                'section_key' => $section['key'],
                'question' => "Jika bagian {$label} berubah, keputusan apa yang harus diambil?",
                'help_text' => 'Hubungkan ke keputusan atau tindakan.',
                'sort_order' => $order++,
            ]);
        }
    }

    /**
     * @param  array<string, mixed>  $definition
     */
    private function syncTemplate(Framework $framework, array $definition): void
    {
        $schema = $definition['schema'];
        $data = [];

        foreach ($schema['sections'] ?? [] as $section) {
            $data[$section['key']] = $this->templateValue($section, $definition['name']);
        }

        $framework->templates()->updateOrCreate(
            ['name' => 'Template umum '.$framework->name],
            [
                'description' => 'Prompt awal untuk mengisi '.$framework->name.'.',
                'template_data' => $data,
                'visibility' => 'public',
                'published_at' => now(),
            ],
        );
    }

    /**
     * @param  array<string, mixed>  $definition
     */
    private function syncExamples(Framework $framework, array $definition): void
    {
        $sectors = Sector::query()->whereIn('slug', ['retail', 'software-it', 'restaurant-fnb'])->get();

        foreach ($sectors as $sector) {
            $data = [];

            foreach ($definition['schema']['sections'] ?? [] as $section) {
                $data[$section['key']] = $this->exampleValue($section, $framework->name, $sector->name);
            }

            $framework->examples()->updateOrCreate(
                [
                    'sector_id' => $sector->id,
                    'title' => $framework->name.' — '.$sector->name,
                ],
                [
                    'summary' => 'Contoh pengisian '.$framework->name.' untuk bisnis '.$sector->name.'.',
                    'business_profile' => [
                        'sector' => $sector->name,
                        'company_size' => '8–20 orang',
                        'market' => 'Lokal',
                        'stage' => 'Growth',
                    ],
                    'example_data' => $data,
                    'is_featured' => $sector->slug === 'retail',
                    'published_at' => now(),
                ],
            );
        }
    }

    private function seedRelationships(): void
    {
        foreach (FrameworkCatalog::activeFrameworks() as $definition) {
            $source = Framework::query()->where('slug', $definition['slug'])->first();

            if (! $source) {
                continue;
            }

            foreach ($definition['next'] ?? [] as $priority => $slug) {
                $target = Framework::query()->where('slug', $slug)->first();

                if (! $target) {
                    continue;
                }

                FrameworkRelationship::query()->updateOrCreate(
                    [
                        'source_framework_id' => $source->id,
                        'target_framework_id' => $target->id,
                        'relationship_type' => FrameworkRelationshipType::RecommendedNext,
                    ],
                    [
                        'explanation' => 'Langkah berikutnya yang biasa dipakai setelah '.$source->name.'.',
                        'priority' => $priority + 1,
                    ],
                );
            }

            foreach ($definition['import_to'] ?? [] as $targetSlug => $fields) {
                $target = Framework::query()->where('slug', $targetSlug)->first();

                if (! $target) {
                    continue;
                }

                FrameworkRelationship::query()->updateOrCreate(
                    [
                        'source_framework_id' => $source->id,
                        'target_framework_id' => $target->id,
                        'relationship_type' => FrameworkRelationshipType::ProvidesInputTo,
                    ],
                    [
                        'mapping_rule' => ['fields' => $fields],
                        'explanation' => 'Impor data dari '.$source->name.' ke '.$target->name.'.',
                        'priority' => 1,
                    ],
                );

                FrameworkRelationship::query()->updateOrCreate(
                    [
                        'source_framework_id' => $source->id,
                        'target_framework_id' => $target->id,
                        'relationship_type' => FrameworkRelationshipType::ConvertsTo,
                    ],
                    [
                        'mapping_rule' => ['fields' => $fields],
                        'explanation' => $source->name.' dapat dikonversi menjadi '.$target->name.'.',
                        'priority' => 1,
                    ],
                );
            }
        }
    }

    private function seedJourneys(): void
    {
        foreach (FrameworkCatalog::journeys() as $definition) {
            $journey = Journey::query()->updateOrCreate(
                ['slug' => $definition['slug']],
                [
                    'name' => $definition['name'],
                    'description' => $definition['description'],
                    'audience' => $definition['audience'],
                    'status' => JourneyStatus::Published,
                    'sort_order' => $definition['sort_order'],
                ],
            );

            $journey->steps()->delete();

            foreach ($definition['steps'] as $index => $step) {
                $framework = Framework::query()->where('slug', $step['slug'])->first();

                if (! $framework) {
                    continue;
                }

                $journey->steps()->create([
                    'framework_id' => $framework->id,
                    'step_no' => $index + 1,
                    'title' => $step['title'],
                    'instruction' => $step['instruction'],
                    'optional' => $step['optional'] ?? false,
                ]);
            }
        }
    }

    /**
     * @param  array<string, mixed>  $section
     */
    private function templateValue(array $section, string $framework): mixed
    {
        return match ($section['type']) {
            'repeatable_statement' => [[
                'id' => (string) Str::uuid(),
                'text' => 'Tulis poin '.$section['label'].' yang paling relevan untuk '.$framework.'.',
                'importance' => 3,
                'confidence' => 3,
                'evidence' => [],
            ]],
            'repeatable_text' => ['Contoh item'],
            'table' => [[
                'id' => (string) Str::uuid(),
                'text' => 'Item pertama',
            ]],
            'questionnaire_dimension' => 5,
            'boolean' => false,
            default => '',
        };
    }

    /**
     * @param  array<string, mixed>  $section
     */
    private function exampleValue(array $section, string $framework, string $sector): mixed
    {
        return match ($section['type']) {
            'repeatable_statement' => [
                [
                    'id' => (string) Str::uuid(),
                    'text' => $section['label'].' 1 untuk bisnis '.$sector,
                    'importance' => 4,
                    'confidence' => 4,
                    'evidence' => ['Catatan operasional '.$sector],
                ],
                [
                    'id' => (string) Str::uuid(),
                    'text' => $section['label'].' 2 yang memengaruhi keputusan '.$framework,
                    'importance' => 3,
                    'confidence' => 3,
                    'evidence' => [],
                ],
            ],
            'repeatable_text' => ['Kanal Instagram', 'WhatsApp bisnis'],
            'table' => [[
                'id' => (string) Str::uuid(),
                'text' => 'Item contoh '.$section['label'],
                'name' => 'Item contoh',
                'current_state' => 'Kondisi saat ini di '.$sector,
                'desired_state' => 'Kondisi yang diinginkan',
                'gap' => 'Kesenjangan kapasitas',
                'actions' => 'Perbaiki proses inti',
                'objective' => 'Naikkan kualitas layanan',
                'key_result' => 'Retensi klien 80%',
                'metric' => 'Retention rate',
                'baseline' => 60,
                'target' => 80,
                'current' => 64,
                'owner' => 'Manajer operasional',
                'status' => 'on_track',
                'initiative' => 'Perbaiki onboarding',
                'impact' => 4,
                'effort' => 2,
                'item' => 'Keterlambatan pengiriman',
                'value' => 40,
                'percentage' => 40,
                'activity' => 'Penyusunan laporan mingguan',
                'action' => 'Standarkan SOP layanan',
                'stage' => 'awareness',
                'touchpoint' => 'Instagram',
            ]],
            'questionnaire_dimension' => 6,
            'textarea', 'text' => 'Contoh isian '.$section['label'].' pada bisnis '.$sector.'.',
            'percentage' => 40,
            'number', 'score' => 4,
            default => '',
        };
    }

    private function overview(string $name, string $short): string
    {
        return "{$name} adalah framework praktis untuk menata pemikiran bisnis agar tidak berhenti di catatan longgar. {$short} Framework ini dipakai sebagai dokumen kerja: pengguna mempelajari tujuannya, mengisi bagian-bagian utama, menyimpan versi, lalu membandingkannya di periode berikutnya. Hasil yang baik bukan dokumen yang penuh jargon, melainkan pernyataan yang cukup konkret untuk menghasilkan keputusan dan tindakan. Gunakan konteks bisnis Anda sebagai bahan baku, tinjau evidence pada klaim penting, dan sambungkan output ke framework berikutnya agar alur belajar-menerapkan-meninjau tetap hidup.";
    }
}
