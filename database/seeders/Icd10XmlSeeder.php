<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Icd10XmlSeeder extends Seeder
{
    public function run(): void
    {
        $xmlPath = storage_path('app/icd10_who_2019/icd102019en.xml');

        if (!file_exists($xmlPath)) {
            echo "File XML tidak ditemukan di: {$xmlPath}\n";
            echo "Pastikan file icd102019en.xml sudah diletakkan di folder storage/app/icd10_who_2019/\n";
            return;
        }

        echo "Membaca file XML ICD-10...\n";

        libxml_use_internal_errors(true);

        $xml = simplexml_load_file($xmlPath);

        if (!$xml) {
            echo "Gagal membaca XML.\n";
            foreach (libxml_get_errors() as $error) {
                echo $error->message . "\n";
            }
            libxml_clear_errors();
            return;
        }

        $inserted = 0;
        $skipped = 0;

        foreach ($xml->Class as $class) {
            $code = trim((string) $class['code']);
            $kind = trim((string) $class['kind']);

            // Ambil hanya kode ICD-10 diagnosis/category, bukan chapter, block, modifier, dll.
            if ($kind !== 'category') {
                $skipped++;
                continue;
            }

            // Ambil hanya kode ICD-10 dari A00 sampai Z99 beserta subkode.
            if (!$this->isValidIcdCode($code)) {
                $skipped++;
                continue;
            }

            $title = $this->getRubricLabel($class, 'preferred')
                ?: $this->getRubricLabel($class, 'preferredLong')
                ?: $this->getRubricLabel($class, 'text');

            if (!$title) {
                $skipped++;
                continue;
            }

            $description = $this->getRubricLabel($class, 'definition')
                ?: $this->getRubricLabel($class, 'note')
                ?: 'Kode ICD-10 untuk ' . $title . '.';

            $formattedCode = $this->formatCode($code);

            DB::table('icd10_codes')->updateOrInsert(
                ['code' => $formattedCode],
                [
                    'title' => $title,
                    'description' => $description,
                    'keywords' => $this->makeKeywords($formattedCode, $title),
                    'category' => $this->makeCategory($formattedCode),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            $inserted++;
        }

        echo "Selesai.\n";
        echo "Total data ICD-10 masuk/update: {$inserted}\n";
        echo "Total data dilewati: {$skipped}\n";
    }

    private function getRubricLabel($class, string $kind): ?string
    {
        foreach ($class->Rubric as $rubric) {
            if ((string) $rubric['kind'] === $kind) {
                if (isset($rubric->Label)) {
                    return $this->cleanXmlText($rubric->Label->asXML());
                }
            }
        }

        return null;
    }

    private function cleanXmlText(?string $xmlText): ?string
    {
        if (!$xmlText) {
            return null;
        }

        $text = strip_tags($xmlText);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_XML1, 'UTF-8');
        $text = preg_replace('/\s+/', ' ', $text);
        $text = trim($text);

        return $text !== '' ? $text : null;
    }

    private function isValidIcdCode(string $code): bool
    {
        $code = strtoupper(trim($code));
        $code = str_replace('.', '', $code);

        // Format ICD-10 umum: A00, A000, A001, J069, Z999, dst.
        return preg_match('/^[A-Z][0-9]{2}[0-9A-Z]*$/', $code) === 1;
    }

    private function formatCode(string $code): string
    {
        $code = strtoupper(trim($code));
        $code = str_replace('.', '', $code);

        if (strlen($code) > 3) {
            return substr($code, 0, 3) . '.' . substr($code, 3);
        }

        return $code;
    }

    private function makeCategory(string $code): string
    {
        $letter = strtoupper(substr($code, 0, 1));

        return match ($letter) {
            'A', 'B' => 'Penyakit infeksi dan parasit',
            'C', 'D' => 'Neoplasma, darah, dan gangguan imun',
            'E' => 'Endokrin, gizi, dan metabolik',
            'F' => 'Gangguan mental dan perilaku',
            'G' => 'Sistem saraf',
            'H' => 'Mata, telinga, dan organ terkait',
            'I' => 'Sistem sirkulasi',
            'J' => 'Sistem pernapasan',
            'K' => 'Sistem pencernaan',
            'L' => 'Kulit dan jaringan subkutan',
            'M' => 'Muskuloskeletal dan jaringan ikat',
            'N' => 'Sistem genitourinaria',
            'O' => 'Kehamilan, persalinan, dan nifas',
            'P' => 'Kondisi perinatal',
            'Q' => 'Kelainan kongenital',
            'R' => 'Gejala, tanda, dan hasil pemeriksaan abnormal',
            'S', 'T' => 'Cedera, keracunan, dan akibat penyebab luar',
            'U' => 'Kode khusus',
            'V', 'W', 'X', 'Y' => 'Penyebab luar morbiditas dan mortalitas',
            'Z' => 'Faktor yang memengaruhi status kesehatan',
            default => 'Lainnya',
        };
    }

    private function makeKeywords(string $code, string $title): string
    {
        $titleLower = strtolower($title);

        $keywords = [
            strtolower($title),
            str_replace(',', '', strtolower($title)),
        ];

        $dictionary = [
            'cholera' => ['kolera', 'diare berat', 'mencret hebat', 'muntah diare', 'dehidrasi berat'],
            'typhoid' => ['tifus', 'tipes', 'demam tifoid', 'demam lama', 'demam naik turun'],
            'paratyphoid' => ['paratifoid', 'demam paratifoid', 'demam lama', 'gangguan pencernaan'],
            'salmonella' => ['salmonella', 'keracunan makanan', 'diare', 'mual muntah'],
            'shigellosis' => ['disentri', 'diare berdarah', 'bab darah', 'sakit perut'],
            'diarrhoea' => ['diare', 'mencret', 'bab cair', 'sering bab', 'mulas', 'muntaber'],
            'gastroenteritis' => ['gastroenteritis', 'muntaber', 'diare muntah', 'mual muntah', 'perut melilit'],
            'tuberculosis' => ['tb', 'tbc', 'tuberkulosis', 'batuk lama', 'batuk lebih dari 2 minggu', 'batuk darah', 'keringat malam', 'berat badan turun'],
            'plague' => ['pes', 'demam tinggi', 'pembengkakan kelenjar', 'infeksi berat'],
            'tetanus' => ['tetanus', 'rahang kaku', 'kejang otot', 'luka kotor', 'kaku badan'],
            'diphtheria' => ['difteri', 'sakit tenggorokan berat', 'selaput putih tenggorokan', 'sesak'],
            'whooping cough' => ['batuk rejan', 'pertusis', 'batuk keras', 'batuk panjang'],
            'meningococcal' => ['meningitis', 'demam tinggi', 'kaku kuduk', 'sakit kepala berat'],
            'septicaemia' => ['sepsis', 'infeksi darah', 'demam tinggi', 'lemas berat', 'syok'],
            'syphilis' => ['sifilis', 'raja singa', 'luka kelamin', 'penyakit kelamin'],
            'gonococcal' => ['gonore', 'kencing nanah', 'nyeri kencing', 'penyakit kelamin'],
            'chlamydia' => ['klamidia', 'keputihan', 'nyeri kencing', 'penyakit kelamin'],
            'leprosy' => ['kusta', 'lepra', 'mati rasa kulit', 'bercak putih', 'saraf tebal'],
            'dengue' => ['dbd', 'demam berdarah', 'dengue', 'trombosit turun', 'bintik merah', 'mimisan', 'demam tinggi'],
            'malaria' => ['malaria', 'demam menggigil', 'menggigil', 'demam naik turun', 'berkeringat malam'],
            'measles' => ['campak', 'morbili', 'ruam merah', 'demam batuk pilek', 'mata merah'],
            'rubella' => ['rubella', 'campak jerman', 'ruam merah', 'demam ringan'],
            'chickenpox' => ['cacar air', 'varisela', 'bintil air', 'ruam gatal'],
            'herpes' => ['herpes', 'lenting kulit', 'nyeri kulit', 'ruam berkelompok'],
            'viral hepatitis' => ['hepatitis', 'sakit kuning', 'mata kuning', 'kulit kuning', 'urin gelap'],
            'human immunodeficiency virus' => ['hiv', 'aids', 'imun menurun', 'infeksi oportunistik'],
            'covid' => ['covid', 'corona', 'batuk demam sesak', 'hilang penciuman', 'anosmia'],

            'neoplasm' => ['tumor', 'benjolan', 'neoplasma', 'massa', 'kanker'],
            'malignant' => ['kanker', 'tumor ganas', 'benjolan ganas', 'massa ganas'],
            'benign' => ['tumor jinak', 'benjolan jinak', 'massa jinak'],
            'carcinoma' => ['karsinoma', 'kanker', 'tumor ganas'],

            'anaemia' => ['anemia', 'kurang darah', 'lemas', 'pucat', 'mudah capek', 'hb rendah'],
            'hemophilia' => ['hemofilia', 'darah sulit membeku', 'mudah berdarah'],
            'purpura' => ['purpura', 'bintik merah', 'memar mudah', 'perdarahan kulit'],

            'diabetes' => ['diabetes', 'kencing manis', 'gula darah tinggi', 'dm', 'sering kencing', 'sering haus', 'luka sulit sembuh'],
            'thyroid' => ['tiroid', 'gondok', 'leher membesar', 'berdebar', 'berat badan turun'],
            'malnutrition' => ['gizi buruk', 'kurang gizi', 'berat badan kurang', 'anak kurus', 'malnutrisi'],
            'obesity' => ['obesitas', 'kegemukan', 'berat badan berlebih', 'bmi tinggi', 'gemuk'],
            'dehydration' => ['dehidrasi', 'kurang cairan', 'lemas', 'mulut kering', 'mata cekung'],

            'dementia' => ['demensia', 'pikun', 'lupa berat', 'gangguan ingatan'],
            'alzheimer' => ['alzheimer', 'pikun', 'lupa', 'gangguan memori'],
            'schizophrenia' => ['skizofrenia', 'halusinasi', 'waham', 'bicara sendiri'],
            'depression' => ['depresi', 'sedih berkepanjangan', 'tidak semangat', 'sulit tidur', 'putus asa'],
            'anxiety' => ['cemas', 'ansietas', 'gelisah', 'panik', 'jantung berdebar'],
            'panic' => ['panik', 'serangan panik', 'jantung berdebar', 'sesak karena cemas'],
            'insomnia' => ['insomnia', 'sulit tidur', 'tidak bisa tidur', 'sering terbangun malam'],

            'migraine' => ['migrain', 'sakit kepala sebelah', 'nyeri kepala berdenyut', 'mual saat sakit kepala'],
            'headache' => ['sakit kepala', 'kepala pusing', 'kepala nyeri', 'kepala berat', 'cekot cekot'],
            'epilepsy' => ['epilepsi', 'ayan', 'kejang berulang', 'kejang tanpa demam'],
            'stroke' => ['stroke', 'mulut mencong', 'lemah separuh badan', 'bicara pelo', 'tangan kaki lemah'],
            'parkinson' => ['parkinson', 'tremor', 'gemetar', 'gerak lambat', 'kaku'],

            'conjunctivitis' => ['mata merah', 'konjungtivitis', 'belekan', 'mata gatal', 'mata berair'],
            'cataract' => ['katarak', 'penglihatan buram', 'mata berkabut', 'lensa keruh'],
            'glaucoma' => ['glaukoma', 'nyeri mata', 'penglihatan kabur', 'tekanan bola mata'],
            'otitis' => ['infeksi telinga', 'telinga sakit', 'keluar cairan telinga', 'nyeri telinga'],
            'hearing loss' => ['gangguan pendengaran', 'kurang dengar', 'tuli', 'pendengaran menurun'],

            'hypertension' => ['hipertensi', 'darah tinggi', 'tensi tinggi', 'tekanan darah tinggi', 'kepala berat', 'leher tegang'],
            'angina' => ['angina', 'nyeri dada', 'dada terasa berat', 'nyeri menjalar ke lengan'],
            'myocardial infarction' => ['serangan jantung', 'infark jantung', 'nyeri dada hebat', 'keringat dingin'],
            'heart failure' => ['gagal jantung', 'sesak', 'kaki bengkak', 'cepat lelah', 'tidur pakai bantal tinggi'],
            'arrhythmia' => ['aritmia', 'jantung berdebar', 'detak jantung tidak teratur'],
            'haemorrhoids' => ['ambeien', 'wasir', 'bab berdarah', 'benjolan anus', 'nyeri saat bab'],

            'influenza' => ['flu', 'influenza', 'batuk pilek', 'demam pilek', 'badan pegal', 'hidung tersumbat'],
            'acute upper respiratory' => ['ispa', 'batuk', 'pilek', 'sakit tenggorokan', 'flu', 'demam', 'hidung tersumbat'],
            'respiratory' => ['ispa', 'napas', 'batuk', 'pilek', 'sesak napas', 'sakit tenggorokan'],
            'pneumonia' => ['pneumonia', 'paru paru basah', 'sesak napas', 'batuk demam', 'napas cepat'],
            'asthma' => ['asma', 'bengek', 'mengi', 'sesak napas kambuh', 'napas berbunyi'],
            'bronchitis' => ['bronkitis', 'batuk berdahak', 'batuk lama', 'dada terasa berat'],
            'cough' => ['batuk', 'batuk kering', 'batuk berdahak', 'tenggorokan gatal'],

            'gastritis' => ['maag', 'gastritis', 'asam lambung', 'nyeri ulu hati', 'perih lambung', 'mual'],
            'dyspepsia' => ['dispepsia', 'maag', 'perut begah', 'cepat kenyang', 'nyeri ulu hati'],
            'appendicitis' => ['usus buntu', 'apendisitis', 'nyeri perut kanan bawah', 'mual demam'],
            'hernia' => ['hernia', 'turun berok', 'benjolan lipat paha', 'benjolan perut'],
            'constipation' => ['sembelit', 'susah bab', 'bab keras', 'tidak bisa bab'],
            'liver' => ['hati', 'liver', 'sakit kuning', 'mata kuning', 'perut membesar'],

            'dermatitis' => ['dermatitis', 'eksim', 'kulit gatal', 'ruam kulit', 'kulit merah'],
            'urticaria' => ['biduran', 'urtikaria', 'kaligata', 'gatal bentol', 'bentol merah'],
            'scabies' => ['scabies', 'kudis', 'gatal malam hari', 'gatal sela jari', 'gudik'],
            'acne' => ['jerawat', 'acne', 'bruntusan', 'komedo'],
            'abscess' => ['abses', 'bisul', 'benjolan bernanah', 'nanah'],

            'arthritis' => ['radang sendi', 'arthritis', 'nyeri sendi', 'sendi bengkak', 'sendi kaku'],
            'gout' => ['asam urat', 'gout', 'nyeri sendi kaki', 'jempol kaki sakit'],
            'low back pain' => ['nyeri pinggang', 'sakit pinggang', 'low back pain', 'pinggang pegal'],
            'dorsalgia' => ['nyeri punggung', 'sakit punggung', 'punggung pegal'],
            'myalgia' => ['nyeri otot', 'pegal pegal', 'otot sakit'],

            'urinary' => ['isk', 'infeksi saluran kemih', 'anyang anyangan', 'nyeri bak', 'sering kencing', 'urin keruh'],
            'cystitis' => ['sistitis', 'anyang anyangan', 'nyeri bak', 'kencing sakit'],
            'renal' => ['ginjal', 'sakit pinggang', 'gangguan ginjal', 'bengkak kaki', 'kencing berkurang'],
            'kidney' => ['ginjal', 'batu ginjal', 'nyeri pinggang', 'kencing berdarah'],
            'prostate' => ['prostat', 'susah kencing', 'kencing tidak lancar', 'sering kencing malam'],

            'pregnancy' => ['hamil', 'kehamilan', 'ibu hamil', 'kontrol hamil', 'telat haid'],
            'abortion' => ['keguguran', 'abortus', 'perdarahan hamil muda', 'nyeri perut hamil muda'],
            'delivery' => ['persalinan', 'melahirkan', 'partus', 'kontraksi', 'ketuban pecah'],
            'postpartum' => ['nifas', 'setelah melahirkan', 'perdarahan nifas', 'demam nifas'],
            'pre-eclampsia' => ['preeklampsia', 'hipertensi hamil', 'bengkak hamil', 'protein urin'],
            'eclampsia' => ['eklampsia', 'kejang hamil', 'kejang pada ibu hamil'],

            'neonatal' => ['bayi baru lahir', 'neonatus', 'bayi lemah', 'bayi sulit menyusu'],
            'jaundice' => ['kuning', 'ikterus', 'mata kuning', 'kulit kuning', 'bayi kuning'],
            'prematurity' => ['prematur', 'bayi kurang bulan', 'bb lahir rendah'],

            'fever' => ['demam', 'panas', 'badan panas', 'suhu tubuh tinggi', 'meriang', 'menggigil'],
            'pain' => ['nyeri', 'sakit', 'ngilu', 'linu'],
            'nausea' => ['mual', 'ingin muntah', 'perut tidak enak'],
            'vomiting' => ['muntah', 'muntah muntah', 'mual muntah'],
            'dizziness' => ['pusing', 'kepala terasa berputar', 'sempoyongan'],
            'syncope' => ['pingsan', 'hilang kesadaran', 'blackout'],

            'fracture' => ['patah tulang', 'fraktur', 'tulang retak', 'cedera tulang'],
            'sprain' => ['keseleo', 'terkilir', 'pergelangan bengkak'],
            'wound' => ['luka', 'luka robek', 'luka terbuka', 'berdarah'],
            'burn' => ['luka bakar', 'terbakar', 'kulit melepuh', 'tersiram air panas'],
            'poisoning' => ['keracunan', 'muntah setelah makan', 'keracunan makanan'],
        ];

        foreach ($dictionary as $english => $indoKeywords) {
            if (str_contains($titleLower, $english)) {
                $keywords = array_merge($keywords, $indoKeywords);
            }
        }

        $letter = strtoupper(substr($code, 0, 1));

        $chapterKeywords = match ($letter) {
            'A', 'B' => ['infeksi', 'demam', 'penyakit menular', 'bakteri', 'virus', 'parasit'],
            'C', 'D' => ['tumor', 'benjolan', 'kanker', 'neoplasma', 'pemeriksaan lanjutan'],
            'E' => ['metabolik', 'gizi', 'hormon', 'berat badan', 'gula darah'],
            'F' => ['gangguan jiwa', 'cemas', 'depresi', 'perilaku', 'sulit tidur'],
            'G' => ['saraf', 'kejang', 'sakit kepala', 'baal', 'kesemutan'],
            'H' => ['mata', 'telinga', 'penglihatan', 'pendengaran', 'nyeri telinga'],
            'I' => ['jantung', 'pembuluh darah', 'tekanan darah', 'nyeri dada', 'sesak'],
            'J' => ['napas', 'batuk', 'pilek', 'sesak napas', 'tenggorokan'],
            'K' => ['perut', 'mual', 'muntah', 'diare', 'pencernaan'],
            'L' => ['kulit', 'gatal', 'ruam', 'bentol', 'luka kulit'],
            'M' => ['otot', 'sendi', 'tulang', 'nyeri sendi', 'pegal'],
            'N' => ['kencing', 'ginjal', 'saluran kemih', 'nyeri bak', 'urin'],
            'O' => ['hamil', 'kehamilan', 'persalinan', 'ibu hamil', 'nifas'],
            'P' => ['bayi baru lahir', 'neonatus', 'bayi lemah', 'bayi kuning'],
            'Q' => ['bawaan lahir', 'kelainan kongenital', 'cacat bawaan'],
            'R' => ['gejala', 'keluhan', 'hasil pemeriksaan', 'demam', 'nyeri'],
            'S', 'T' => ['cedera', 'jatuh', 'luka', 'trauma', 'patah tulang'],
            'U' => ['kode khusus', 'penyakit khusus', 'kondisi khusus'],
            'V', 'W', 'X', 'Y' => ['kecelakaan', 'jatuh', 'cedera', 'penyebab luar', 'trauma'],
            'Z' => ['kontrol kesehatan', 'skrining', 'imunisasi', 'konseling', 'pemeriksaan'],
            default => ['keluhan umum', 'diagnosis', 'pemeriksaan'],
        };

        $keywords = array_merge($keywords, $chapterKeywords);

        $keywords = array_unique(array_filter(array_map(function ($item) {
            return trim(strtolower($item));
        }, $keywords)));

        return implode(', ', $keywords);
    }
}
