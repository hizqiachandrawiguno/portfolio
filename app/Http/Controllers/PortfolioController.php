<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $bio = [
            'name' => 'Hizqia Chandra Wiguno',
            'nickname' => 'Hizqia',
            'handle' => '@HizqiaChandra',
            'role' => 'Graphic Designer | Key Visual & Brand Design',
            'education' => 'Politeknik Negeri Media Kreatif Jakarta',
            'major' => 'Teknologi Rekayasa Multimedia (TRM)',
            'gpa' => '3.70',
            'status' => 'Tersedia untuk Pekerjaan & Proyek Kreatif',
            'photo' => asset('images/hizqia_profile.webp'),
            'catchy_summary' => 'Membuat identitas visual dan materi komunikasi dengan arah, karakter, dan tujuan di balik setiap detail.',
            'contact' => [
                'email' => 'hizqiachandrawiguno@gmail.com',
                'location' => 'Jakarta / Bogor, Indonesia',
                'instagram' => 'https://instagram.com/HizqiaChandra',
                'linkedin' => 'https://www.linkedin.com/in/hizqiachandrawiguno/',
                'github' => 'https://github.com/hizqiachandrawiguno'
            ]
        ];

        $skills = [
            'output_groups' => [
                [
                    'id' => 'group-graphic',
                    'title' => 'Desain Grafis',
                    'tools' => [
                        ['name' => 'Adobe Photoshop', 'logo' => 'photoshop.svg', 'score' => '9.0'],
                        ['name' => 'Adobe Illustrator', 'logo' => 'illustrator.svg', 'score' => '8.8'],
                        ['name' => 'Canva', 'logo' => 'canva.svg', 'score' => '8.5'],
                    ],
                    'examples' => [
                        ['label' => 'Kopi Kenangan (Avocado Coffee)', 'url' => '#proj-avocado'],
                        ['label' => 'TRAC Astra (Lalala Fest 2025)', 'url' => '#proj-trac-astra'],
                        ['label' => 'DRP Teens', 'url' => '#proj-drp-social'],
                        ['label' => 'Ritistic Project', 'url' => '#proj-ritistic'],
                        ['label' => 'Rawat Rumah Kita (Estate Management)', 'url' => '#proj-estate'],
                    ]
                ],
                [
                    'id' => 'group-video',
                    'title' => 'Video & Motion',
                    'tools' => [
                        ['name' => 'Adobe Premiere Pro', 'logo' => 'premiere.svg', 'score' => '8.0'],
                        ['name' => 'Adobe After Effects', 'logo' => 'aftereffects.svg', 'score' => '7.8'],
                    ],
                    'examples' => [
                        ['label' => 'Eleccion Worship', 'url' => '#proj-eleccion'],
                        ['label' => 'Anak Bertanya', 'url' => '#proj-anak-bertanya'],
                    ]
                ],
                [
                    'id' => 'group-web',
                    'title' => 'Web & Antarmuka',
                    'tools' => [
                        ['name' => 'Figma', 'logo' => 'figma.svg', 'score' => '9.0'],
                        ['name' => 'Laravel', 'icon' => 'fa-brands fa-laravel', 'score' => '8.0'],
                        ['name' => 'Bootstrap', 'icon' => 'fa-brands fa-bootstrap', 'score' => '8.0'],
                        ['name' => 'HTML', 'icon' => 'fa-brands fa-html5', 'score' => '8.0'],
                    ],
                    'examples' => [
                        ['label' => 'PintarBaca', 'url' => '#proj-pintarbaca'],
                        ['label' => 'Portal web komunitas ERC Sawangan', 'url' => '#proj-erc'],
                        ['label' => 'Website DRP Outstanding Teens', 'url' => '#proj-dot-web'],
                    ]
                ]
            ],
            'soft' => [
                [
                    'name' => 'Analisis Brief & Palet Warna Brand',
                    'tag' => 'PRINSIP 01',
                    'badge' => 'Eksplorasi Warna',
                    'icon' => 'fa-solid fa-compass-drafting',
                    'color' => '#E36B32',
                    'bg_gradient' => '#FFFFFF',
                    'desc' => 'Memulai proses dari menganalisis kebutuhan brief dan warna resmi brand, seperti memadukan identitas TRAC Astra dengan atmosfer visual Lalala Festival agar pesan promosi tersampaikan dan brand tetap mudah dikenali.'
                ],
                [
                    'name' => 'Tipografi Rapi & Tidak Menumpuk',
                    'tag' => 'PRINSIP 02',
                    'badge' => 'Keterbacaan Teks',
                    'icon' => 'fa-solid fa-handshake-angle',
                    'color' => '#D97706',
                    'bg_gradient' => '#FFFFFF',
                    'desc' => 'Menjaga susunan teks dan hierarki informasi agar tidak menumpuk di bidang desain, sehingga judul promosi langsung terbaca jelas di layar ponsel maupun materi cetak fisik.'
                ],
                [
                    'name' => 'Kontras Warna & Keselarasan Identitas',
                    'tag' => 'PRINSIP 03',
                    'badge' => 'Kejelasan Visual',
                    'icon' => 'fa-solid fa-microscope',
                    'color' => '#C2410C',
                    'bg_gradient' => '#FFFFFF',
                    'desc' => 'Menjaga kontras warna antara teks dan latar belakang serta menghindari kombinasi warna yang bertabrakan, memastikan materi visual mewakili brand dan nyaman dilihat.'
                ]
            ]
        ];

        // Pengalaman (sumber: LinkedIn). Kategori: Magang, Freelance, Organisasi.
        $experiences = [
            [
                'id' => 'exp-buana',
                'layer_num' => '01',
                'title' => 'CV. Buana Sejahtera Transindo',
                'role' => 'Digital Marketing Support (Freelance)',
                'period' => '05/2026 - 08/2026',
                'category' => 'Freelance',
                'badge' => 'Freelance',
                'type' => 'Freelance',
                'icon' => 'fa-solid fa-bullhorn',
                'accent' => '#EA580C',
                'is_active' => false,
                'short_desc' => 'Mendukung kebutuhan digital marketing perusahaan secara freelance.',
                'details' => [
                    'company' => 'CV. Buana Sejahtera Transindo',
                    'workflow' => "1. Mendukung kegiatan digital marketing perusahaan sebagai freelance.",
                    'achievements' => [],
                    'tools' => [],
                    'learnings' => 'Pengalaman mendukung kebutuhan digital marketing perusahaan secara langsung sebagai freelance.',
                    'gallery' => []
                ]
            ],
            [
                'id' => 'exp-sera',
                'layer_num' => '02',
                'title' => 'Serasi Autoraya (SERA), part of Astra',
                'role' => 'Marketing Communications Intern',
                'period' => '08/2025 - 12/2025',
                'category' => 'Magang',
                'badge' => 'Magang Astra Group',
                'type' => 'Magang Astra Group',
                'icon' => 'fa-solid fa-briefcase',
                'accent' => '#C2410C',
                'is_active' => false,
                'short_desc' => 'Merancang key visual, materi promosi digital, dan materi event offline untuk TRAC dan IBID sesuai brand guideline Astra.',
                'details' => [
                    'company' => 'Serasi Autoraya (SERA), part of Astra',
                    'workflow' => "1. Menganalisis brief kebutuhan promosi dan menerapkan dokumen Brand Guidelines Astra (warna resmi brand, tipografi, & logo clearance).\n2. Merancang materi 3D Spatial & POSM Event fisik (Desain Tenda Booth 3x3 M, Standing Banner 60x160 cm, serta Backdrop Stage Sales Forum 2025 skala 1:10).\n3. Mengeksekusi Digital Key Visual (KV) dengan teknik photo compositing bertema liburan (efek 3D pop-out smartphone).\n4. Memproduksi materi promosi aktivasi booth, twibbon interaktif, dan kampanye seasonal kreatif (TRAC & IBID Christmas Trees).",
                    'achievements' => [
                        ['value' => '30+', 'label' => 'Key visual & turunannya (TRAC & IBID)'],
                        ['value' => '15+', 'label' => 'Event offline'],
                    ],
                    'tools' => ['Adobe Photoshop', 'Adobe Illustrator', 'Photo Compositing', '3D Spatial Mockup', 'Figma', 'Print Scale Layout'],
                    'learnings' => 'Menguasai ekosistem desain kampanye 360° (Spatial Event Stage, POSM Cetak, Digital Manipulation, hingga Social Engagement Twibbon) dengan kepatuhan tinggi terhadap Brand Guidelines Astra Group serta koordinasi efektif bersama tim Marketing Communication.',
                    'gallery' => $this->tracWorks()
                ]
            ],
            [
                'id' => 'exp-pharos',
                'layer_num' => '03',
                'title' => 'PT Pharos Indonesia',
                'role' => 'Digital Marketing & Graphic Design Intern',
                'period' => '01/2025 - 07/2025',
                'category' => 'Magang',
                'badge' => 'Magang',
                'type' => 'Internship Program',
                'icon' => 'fa-solid fa-video',
                'accent' => '#D97706',
                'is_active' => false,
                'short_desc' => 'Memproduksi 50+ aset visual untuk iDokter by Panakea: infografis edukasi kesehatan dan cover video pendek.',
                'details' => [
                    'company' => 'PT Pharos Indonesia',
                    'workflow' => "1. Riset & formulasi konten edukasi kesehatan digital (platform iDokter by Panakea) dengan pendekatan visual yang ramah dan mudah dipahami masyarakat.\n2. Merancang infografis kesehatan bertema edukasi HIV dengan tipografi dinamis, ilustrasi ekspresif, dan hierarki pertanyaan medis (Q&A).\n3. Mengembangkan ide kreatif & memproduksi video pendek TikTok/Reels interaktif (tren Gen-Z, komedi situasi kantor, & motion challenge).\n4. Menyunting visual cover, layout tipografi retro/grid, dan aset stiker digital untuk konten media sosial.",
                    'achievements' => [
                        ['value' => '50+', 'label' => 'Aset visual (iDokter by Panakea)'],
                    ],
                    'tools' => ['Adobe Photoshop', 'Adobe Illustrator', 'Adobe Premiere Pro', 'Social Media Strategy'],
                    'learnings' => 'Mengasah visual storytelling dalam menerjemahkan topik medis yang sensitif menjadi konten edukatif yang mudah dipahami, serta menguasai alur video pendek (TikTok/Reels) untuk audiens muda.',
                    'gallery' => [
                        [
                            'title' => 'Edukasi: Menghapus Stigma HIV',
                            'category' => 'Health Edu Infographic',
                            'image' => asset('images/pharos_edukasi_stigma_hiv.webp'),
                            'caption' => 'Desain konten edukasi digital iDokter by Panakea (Pharos) dengan tipografi ekspresif dan visual emosional untuk mengedukasi masyarakat tentang stigma HIV.'
                        ],
                        [
                            'title' => 'Edukasi: Mengapa Tes HIV Penting?',
                            'category' => 'Medical Q&A Content',
                            'image' => asset('images/pharos_edukasi_tes_hiv.webp'),
                            'caption' => 'Infografis Q&A medis bertema pentingnya deteksi dini HIV dengan representasi nakes ramah dan skema warna hijau khas platform kesehatan iDokter.'
                        ],
                        [
                            'title' => 'TikTok Cover: POV Gen-Z Saat Puasa',
                            'category' => 'Short Video / TikTok Content',
                            'image' => asset('images/pharos_tiktok_genz_puasa.webp'),
                            'caption' => 'Desain cover & konsep konten video pendek situasi komedi Gen-Z di lingkungan kantor farmasi Pharos dengan bingkai retro grid browser.'
                        ],
                        [
                            'title' => 'TikTok Cover: Butuh Ini Bukan Cinta!',
                            'category' => 'Viral Trend & Entertainment',
                            'image' => asset('images/pharos_tiktok_butuh_ini.webp'),
                            'caption' => 'Aset visual cover video pendek dengan gaya stiker kertas sobek (ripped paper) yang ekspresif untuk mendorong interaksi dan retensi audiens TikTok.'
                        ],
                        [
                            'title' => 'TikTok Cover: Velocity Pro Challenge',
                            'category' => 'Trend & Motion Content',
                            'image' => asset('images/pharos_tiktok_velocity_pro.webp'),
                            'caption' => 'Desain thumbnail video tren Velocity Pro dengan elemen doodle graffiti, kacamata pixel, dan rantai emas untuk nuansa konten pop-culture yang seru.'
                        ]
                    ]
                ]
            ],
            [
                'id' => 'exp-erc-ui',
                'layer_num' => '04',
                'title' => 'ERC Sawangan',
                'role' => 'Web UI Designer (Freelance)',
                'period' => '01/2023 - 08/2023',
                'category' => 'Freelance',
                'badge' => 'Freelance',
                'type' => 'Freelance',
                'icon' => 'fa-solid fa-pen-ruler',
                'accent' => '#E36B32',
                'is_active' => false,
                'short_desc' => 'Merancang antarmuka website ERC Sawangan bersama product manager dan engineer.',
                'details' => [
                    'company' => 'ERC Sawangan',
                    'workflow' => "1. Merancang tampilan (UI) website ERC Sawangan.\n2. Berkolaborasi dengan product manager dan engineer agar desain tetap sesuai brand dan bisa diimplementasikan.",
                    'achievements' => [],
                    'tools' => ['Figma', 'UI Design'],
                    'learnings' => 'Menyelaraskan desain dengan kebutuhan produk dan batasan teknis lewat kerja bareng tim product dan engineering.',
                    'gallery' => []
                ]
            ],
            [
                'id' => 'exp-erc-video',
                'layer_num' => '05',
                'title' => 'ERC Sawangan',
                'role' => 'Video Editor (Freelance)',
                'period' => '03/2022 - 11/2022',
                'category' => 'Freelance',
                'badge' => 'Freelance',
                'type' => 'Freelance',
                'icon' => 'fa-solid fa-film',
                'accent' => '#EA580C',
                'is_active' => false,
                'short_desc' => 'Menyunting video program #AnakBertanya untuk ERC Sawangan.',
                'details' => [
                    'company' => 'ERC Sawangan',
                    'workflow' => "1. Menyunting video program #AnakBertanya.",
                    'achievements' => [],
                    'tools' => ['Adobe Premiere Pro', 'Adobe After Effects'],
                    'learnings' => 'Mengasah alur penyuntingan video program berseri, dari talkshow hingga motion graphic.',
                    'gallery' => []
                ]
            ],
            [
                'id' => 'exp-kemenparekraf',
                'layer_num' => '06',
                'title' => 'Kemenparekraf',
                'role' => 'Graphic Designer (Freelance)',
                'period' => '04/2021',
                'category' => 'Freelance',
                'badge' => 'Freelance',
                'type' => 'Freelance',
                'icon' => 'fa-solid fa-palette',
                'accent' => '#D97706',
                'is_active' => false,
                'short_desc' => 'Merancang marketing kit PMK3I.',
                'details' => [
                    'company' => 'Kemenparekraf',
                    'workflow' => "1. Merancang marketing kit PMK3I.",
                    'achievements' => [],
                    'tools' => ['Adobe Photoshop', 'Adobe Illustrator'],
                    'learnings' => 'Pengalaman mengerjakan materi desain untuk instansi pemerintah.',
                    'gallery' => []
                ]
            ],
            [
                'id' => 'exp-eguards',
                'layer_num' => '07',
                'title' => 'eGuards Indonesia',
                'role' => 'Graphic Design Intern (Project Leader)',
                'period' => '01/2021 - 07/2021',
                'category' => 'Magang',
                'badge' => 'Magang',
                'type' => 'Internship Program',
                'icon' => 'fa-solid fa-palette',
                'accent' => '#EA580C',
                'is_active' => false,
                'short_desc' => 'Memproduksi konten visual untuk platform cetak dan digital, termasuk website, media sosial, dan materi kampanye eGuards Indonesia.',
                'details' => [
                    'company' => 'eGuards Indonesia',
                    'workflow' => "1. Memproduksi visual content untuk media cetak dan platform digital (website, media sosial, serta materi kampanye).\n2. Berkolaborasi dalam penyusunan visual promosi kampanye bersama instansi terkait.\n3. Memperkuat citra dan konsistensi identitas visual brand eGuards di berbagai platform online.",
                    'achievements' => [],
                    'tools' => ['Adobe Photoshop', 'Adobe Illustrator', 'Canva', 'Digital Media Design'],
                    'learnings' => 'Mengasah keahlian eksekusi desain grafis multi-platform (print & digital), adaptasi visual identity brand, serta alur kerja produksi materi promosi profesional.',
                    'gallery' => []
                ]
            ],
            [
                'id' => 'exp-drp',
                'layer_num' => '08',
                'title' => 'DRP Outstanding Teens - ERC Sawangan',
                'role' => 'Chairman, Teens Department',
                'period' => '09/2025 - Sekarang',
                'category' => 'Organisasi',
                'badge' => 'Ketua',
                'type' => 'Leadership / Organisasi',
                'icon' => 'fa-solid fa-users',
                'accent' => '#EA580C',
                'is_active' => true,
                'short_desc' => 'Memimpin komunitas remaja gereja: perencanaan 15+ event per tahun, 30 pengerja, annual retreat 300+ peserta, serta pembinaan 30 kader kepemimpinan remaja.',
                'details' => [
                    'company' => 'DRP Outstanding Teens - ERC Sawangan',
                    'workflow' => "1. Menetapkan visi strategis dan sasaran target komunitas.\n2. Memimpin perencanaan dan eksekusi 15+ event per tahun, termasuk annual retreat untuk 300+ peserta.\n3. Mendelegasikan dan mengoordinasikan tanggung jawab kepada 30 pengerja agar seluruh program berjalan lancar.\n4. Membimbing serta mementori 30 anggota remaja melalui program kepemimpinan untuk mencetak calon-calon pemimpin baru.",
                    'achievements' => [
                        ['value' => '15+', 'label' => 'Event per tahun'],
                        ['value' => '30', 'label' => 'Pengerja dikoordinasi'],
                        ['value' => '300+', 'label' => 'Peserta annual retreat'],
                        ['value' => '30', 'label' => 'Kader remaja dibina'],
                    ],
                    'tools' => ['Leadership Management', 'Event Planning', 'Team Mentoring', 'Public Speaking'],
                    'learnings' => 'Mengasah kepemimpinan strategis, manajemen acara skala besar (300+ peserta), pembinaan talenta kepemimpinan, serta koordinasi tim cross-functional secara berkelanjutan.',
                    'gallery' => []
                ]
            ],
            [
                'id' => 'exp-drp-wakil',
                'layer_num' => '09',
                'title' => 'DRP Outstanding Teens - ERC Sawangan',
                'role' => 'Vice Chairman & Head of Social Media Division',
                'period' => '01/2020 - 09/2025',
                'category' => 'Organisasi',
                'badge' => 'Wakil Ketua',
                'type' => 'Leadership / Social Media',
                'icon' => 'fa-solid fa-hashtag',
                'accent' => '#EA580C',
                'is_active' => false,
                'short_desc' => 'Memimpin divisi social media dan merancang 70+ desain konten dalam 1 tahun. Sebelumnya Social Media Designer (07/2019 - 03/2024).',
                'details' => [
                    'company' => 'DRP Outstanding Teens - ERC Sawangan',
                    'workflow' => "1. Memimpin divisi social media sebagai Head of Social Media Division, sekaligus menjabat Wakil Ketua komunitas.\n2. Merancang 70+ desain konten Instagram selama 1 tahun, termasuk arsip feed mingguan.\n3. Sebelumnya menjabat Social Media Designer (07/2019 - 03/2024).",
                    'achievements' => [
                        ['value' => '70+', 'label' => 'Desain konten dalam 1 tahun'],
                    ],
                    'tools' => ['Photoshop', 'Illustrator', 'Content Design', 'Team Leadership'],
                    'learnings' => 'Menjaga konsistensi produksi konten mingguan dan memimpin divisi kreatif.',
                    'gallery' => []
                ]
            ],
            [
                'id' => 'exp-konselor',
                'layer_num' => '10',
                'title' => 'Peer Counselor Organization Polimedia',
                'role' => 'Peer Counselor & Event Team Leader Psychology Fest 2024 & 2025',
                'period' => '04/2024 - 08/2026',
                'category' => 'Organisasi',
                'badge' => 'Organisasi Kampus',
                'type' => 'Organisasi Kampus',
                'icon' => 'fa-solid fa-hands-holding-child',
                'accent' => '#E36B32',
                'is_active' => false,
                'short_desc' => 'Konselor sebaya di Polimedia dan memimpin tim event Psychology Fest 2024 dan 2025.',
                'details' => [
                    'company' => 'Peer Counselor Organization Polimedia',
                    'workflow' => "1. Menjadi konselor sebaya di kampus Polimedia.\n2. Memimpin tim event Psychology Fest 2024 dan 2025.",
                    'achievements' => [
                        ['value' => '2', 'label' => 'Edisi Psychology Fest dipimpin (2024 & 2025)'],
                    ],
                    'tools' => ['Event Management', 'Team Leadership', 'Counseling Ethics'],
                    'learnings' => 'Mengembangkan kepemimpinan tim event dan kemampuan mendengarkan aktif.',
                    'gallery' => [
                        [
                            'title' => 'Tim Peer Counselor & Panitia Psychology Fest',
                            'category' => 'Dokumentasi Kepanitiaan',
                            'image' => asset('images/konselor_psychology_fest.webp'),
                            'caption' => 'Foto bersama tim Peer Counselor Polimedia dan panitia Psychology Fest.'
                        ]
                    ]
                ]
            ]
        ];

        // Official BNSP & Verification Certificates Section Data
        $certificates = [
            [
                'id' => 'cert-bnsp-official',
                'is_featured' => true,
                'title' => 'Sertifikat Kompetensi BNSP - Junior Graphic Designer',
                'issuer' => 'Badan Nasional Sertifikasi Profesi (BNSP) & LSP P3 Teknologi Digital',
                'cert_num' => '62090 2166 3 0099707 2024',
                'reg_num' => 'TIK 1565 22215 2024',
                'year' => '07/2024 - 07/2027',
                'badge' => 'Sertifikasi Profesi BNSP',
                'icon' => 'fa-solid fa-award',
                'color' => '#C24E19',
                'pdf_url' => asset('images/cert_bnsp.pdf'),
                'desc' => 'Sertifikat Kompetensi Profesi Resmi dari Badan Nasional Sertifikasi Profesi (BNSP) Republik Indonesia atas nama Hizqia Chandra Wiguno. Diterbitkan di Yogyakarta oleh Lembaga Sertifikasi Profesi Teknologi Digital.',
                'competencies_sentence' => 'Unit kompetensi teruji mencakup pengaplikasian prinsip dasar desain, penerapan prinsip komunikasi dan design brief, pengoperasian perangkat lunak desain, hingga penciptaan karya desain grafis terstandar nasional.',
                'competencies' => [
                    'Mengaplikasikan Prinsip Dasar Desain',
                    'Menerapkan Prinsip Dasar Komunikasi',
                    'Menerapkan Design Brief',
                    'Mengoperasikan Perangkat Lunak Desain',
                    'Menciptakan Karya Desain'
                ]
            ],
            [
                'id' => 'cert-kominfo-vsga',
                'is_featured' => false,
                'title' => 'Sertifikat Pelatihan Kominfo - Junior Graphic Designer',
                'issuer' => 'BPSDMP Jakarta & Digital Talent Scholarship Kominfo RI',
                'cert_num' => null,
                'reg_num' => null,
                'year' => '07/2024',
                'badge' => 'Pelatihan Kominfo RI',
                'icon' => 'fa-solid fa-graduation-cap',
                'color' => '#D97706',
                'pdf_url' => asset('images/cert_kominfo.pdf'),
                'desc' => 'Sertifikat Kelulusan Pelatihan Intensif Vocational School Graduate Academy (VSGA) Digital Talent Scholarship Kominfo RI untuk skema Junior Graphic Designer (24 Jam Pelatihan).',
                'competencies_sentence' => 'Pelatihan intensif 24 JP meliputi prinsip desain, komunikasi visual, perancangan brief, dan eksekusi karya desain.',
                'competencies' => []
            ],
            [
                'id' => 'cert-rubrik-ai',
                'is_featured' => false,
                'title' => 'Sertifikat Rubrik Grafis - Mastering Adobe Illustrator',
                'issuer' => 'Rubrik Grafis (Kelas Kreatif Digital)',
                'cert_num' => null,
                'reg_num' => null,
                'year' => '05/2024',
                'badge' => 'Kelas Online Terverifikasi',
                'icon' => 'fa-solid fa-pen-nib',
                'color' => '#EA580C',
                'pdf_url' => asset('images/cert_rubrik_ai.pdf'),
                'desc' => 'Sertifikat Penguasaan Perangkat Lunak Adobe Illustrator dari Rubrik Grafis: pembuatan aset vektor, manajemen warna, dan tata letak tipografi artboard.',
                'competencies_sentence' => 'Penguasaan pen tool, pathfinder, shape builder, color swatches, dan typography artboard layout.',
                'competencies' => []
            ],
            [
                'id' => 'cert-rubrik-ui',
                'is_featured' => false,
                'title' => 'Sertifikat Rubrik Grafis - UI Design for Landing Page',
                'issuer' => 'Rubrik Grafis (Kelas Kreatif Digital)',
                'cert_num' => null,
                'reg_num' => null,
                'year' => '05/2024',
                'badge' => 'Kelas Online Terverifikasi',
                'icon' => 'fa-solid fa-laptop-code',
                'color' => '#E36B32',
                'pdf_url' => asset('images/cert_rubrik_ui.pdf'),
                'desc' => 'Sertifikat Perancangan Antarmuka Web Landing Page dari Rubrik Grafis: struktur hierarki visual, komponen modern, dan responsive grid layout.',
                'competencies_sentence' => 'User journey mapping, wireframing, high-fidelity UI layouting, dan responsive grid.',
                'competencies' => []
            ],
            [
                'id' => 'cert-canva',
                'is_featured' => false,
                'title' => 'Canva Design School - Graphic Design Essentials',
                'issuer' => 'Canva Design School',
                'cert_num' => null,
                'reg_num' => null,
                'year' => '02/2025',
                'badge' => 'Kelas Online',
                'icon' => 'fa-solid fa-palette',
                'color' => '#D97706',
                'pdf_url' => null,
                'desc' => 'Dasar-dasar desain grafis dari Canva Design School.',
                'competencies_sentence' => '',
                'competencies' => []
            ],
            [
                'id' => 'cert-udemy-dm',
                'is_featured' => false,
                'title' => 'Udemy - Digital Marketing Masterclass',
                'issuer' => 'Udemy',
                'cert_num' => null,
                'reg_num' => null,
                'year' => '01/2026',
                'badge' => 'Kelas Online',
                'icon' => 'fa-solid fa-bullhorn',
                'color' => '#EA580C',
                'pdf_url' => null,
                'desc' => 'Kelas digital marketing dari Udemy.',
                'competencies_sentence' => '',
                'competencies' => []
            ]
        ];

        // 8 Curated Flagship Projects (Ordered according to editorial grid rows: Baris 1 TRAC Astra, Baris 2 Traveloka & DRP, Baris 3 PintarBaca, ERC & Ritistic, Baris 4 Eleccion & Anak Bertanya)
        $projects = [
            // PROYEK KONSEP OTHMAN (punya halaman detail sendiri)
            [
                'id' => 'proj-othman',
                'title' => 'Othman — Trame: Behind the Weft',
                'category' => 'graphic',
                'category_label' => 'Graphic Design / Social Media Design',
                'action_type' => 'page',
                'page_url' => route('portfolio.othman'),
                'btn_text' => 'Lihat Studi Kasus',
                'btn_icon' => 'fa-arrow-right',
                'image' => asset('assets/img/othman/08-cover-169.webp'),
                'thumb' => asset('assets/img/othman/03-carousel-1.webp'),
                'image_alt' => 'Sampul proyek konsep Behind the Weft: ringkasan insight, peluang, deliverables, palet warna, dan foto model berjaket garis',
                'image_width' => 1600,
                'image_height' => 900,
                'is_featured' => false,
                'short_desc' => 'Konsep seri konten untuk koleksi Trame: cerita di balik kain setiap jaket, diterapkan ke feed, carousel, reels, lookbook, display toko, dan banner e-commerce.',
                'full_desc' => 'Konsep seri konten untuk koleksi Trame: cerita di balik kain setiap jaket, diterapkan ke feed, carousel, reels, lookbook, display toko, dan banner e-commerce.',
                'tags' => ['Adobe Photoshop', 'Adobe Illustrator', 'Figma'],
                'accent' => '#4A2F1E'
            ],

            // PROYEK KONSEP: CHRISTMAS, WRAPPED IN BERRIES (punya halaman detail sendiri)
            [
                'id' => 'proj-berries',
                'title' => 'Christmas, Wrapped in Berries',
                'category' => 'graphic',
                'category_label' => 'Illustration / Social Media Design / Copywriting',
                'action_type' => 'page',
                'page_url' => route('portfolio.berries'),
                'btn_text' => 'Lihat Studi Kasus',
                'btn_icon' => 'fa-arrow-right',
                'image' => asset('assets/img/berries/stage.webp'),
                'thumb' => asset('assets/img/berries/05-post.webp'),
                'image_alt' => 'Enam desain kampanye: dua ilustrasi stroberi, feed post All I Want for Christmas Is Berries, dan Instagram Story Christmas, wrapped in Berries',
                'image_width' => 1600,
                'image_height' => 900,
                'is_featured' => false,
                'short_desc' => '1 biji, 6 desain: kampanye Natal yang dibangun dari detail terkecil.',
                'full_desc' => '1 biji, 6 desain: kampanye Natal yang dibangun dari detail terkecil.',
                'tags' => ['Adobe Illustrator'],
                'accent' => '#792928'
            ],

            // SOROTAN ATAS: KOPI KENANGAN AVOCADO COFFEE (PROYEK KONSEP MAGANGHUB)
            [
                'id' => 'proj-avocado',
                'case_study' => [
                    'context' => 'Proyek konsep untuk seleksi MagangHub: relaunch resep baru Avocado Coffee (v2) dari Kopi Kenangan, dengan ide "Mantan Favoritmu balik, kali ini lebih baik". Dibuat sebagai proyek konsep, bukan materi resmi Kopi Kenangan.',
                    'problem' => 'Produk lama kembali dengan resep baru. Pesan perubahannya (espresso lebih seimbang, alpukat lebih banyak, susu segar) harus langsung terbaca, dan satu visual harus bekerja di poster, feed, banner, serta tampilan aplikasi.',
                    'solution' => 'Saya memakai latar merah marun khas brand dengan cahaya di belakang gelas, headline serif tebal "Avocado Coffee" dengan aksen kuning, dan tiga keunggulan produk sebagai callout berpanah yang mengelilingi foto gelas. Stempel "Resep Baru v2 2026" dan label "New Recipe" menandai pembaruan. Materi lalu diterapkan ke mockup Kenangan App: home banner, pop-up, dan splash ad, plus animasi singkat.',
                    'result' => 'Satu paket materi relaunch yang konsisten: poster 9:16, feed 4:5, banner 16:9, mockup aplikasi, dan animasi. Ini proyek konsep, bukan kampanye yang tayang.',
                ],
                'title' => 'Kopi Kenangan - Relaunch Avocado Coffee',
                'category' => 'graphic',
                'category_label' => 'Design Test MagangHub (Konsep)',
                'action_type' => 'modal',
                'modal_target' => '#avocadoDemoModal',
                'btn_text' => 'Lihat Galeri Avocado Coffee',
                'btn_icon' => 'fa-images',
                'image' => asset('images/avocado_banner_169.webp'),
                'is_featured' => true,
                'grid_class' => 'col-12',
                'card_layout' => 'featured',
                'short_desc' => 'Proyek konsep untuk seleksi MagangHub: relaunch resep baru Avocado Coffee dengan poster 9:16, feed 4:5, banner 16:9, mockup Kenangan App, dan animasi singkat.',
                'full_desc' => 'Proyek konsep untuk seleksi MagangHub: relaunch Avocado Coffee v2 dari Kopi Kenangan. Terdiri dari poster 9:16, feed 4:5, banner 16:9, mockup home banner, pop-up, dan splash ad di Kenangan App, serta animasi singkat. Dibuat sebagai proyek konsep, bukan materi resmi.',
                'tags' => ['Photoshop', 'Illustrator', 'Motion'],
                'accent' => '#7F1618',
                'gallery_items' => [
                    ['id' => 'avocado-banner', 'title' => 'Banner 16:9', 'category' => 'Banner Landscape 16:9', 'image' => asset('images/avocado_banner_169.webp'), 'desc' => 'Versi landscape untuk banner dan layar: produk di sisi kanan, headline dan pesan utama di kiri.'],
                    ['id' => 'avocado-poster', 'title' => 'Poster 9:16: Kenalan lagi sama Avocado Coffee', 'category' => 'Key Visual 9:16', 'image' => asset('images/avocado_poster_916.webp'), 'desc' => 'Key visual utama: gelas Avocado Coffee dengan splash, tiga callout keunggulan resep baru, stempel "Resep Baru v2", dan ajakan pesan lewat Kenangan App.'],
                    ['id' => 'avocado-feed', 'title' => 'Feed Instagram 4:5', 'category' => 'Feed Instagram 4:5', 'image' => asset('images/avocado_feed_45.webp'), 'desc' => 'Versi feed dari key visual yang sama, dengan komposisi disesuaikan ke rasio 4:5 agar headline dan produk tetap terbaca di timeline.'],
                    ['id' => 'avocado-mockup', 'title' => 'Mockup Kenangan App', 'category' => 'Mockup Aplikasi', 'image' => asset('images/avocado_mockup_app.webp'), 'desc' => 'Penerapan di aplikasi: home banner, pop-up, dan splash ad, untuk menguji keterbacaan visual di layar ponsel.'],
                ]
            ],

            // =========================================================================
            // BARIS 1: FULL SIZE 3 GRID (TRAC ASTRA HIGHLIGHTED FLAGSHIP)
            // =========================================================================
            [
                'id' => 'proj-trac-astra',
                'case_study' => [
                    'context' => 'TRAC (member of Astra) membuka booth aktivasi di Lalala Festival 2025, festival musik yang pengunjungnya sebagian besar anak muda dan sedang tidak memikirkan sewa mobil.',
                    'problem' => 'Booth harus patuh pada brand guideline Astra yang ketat, tapi juga harus bersaing dengan visual festival yang ramai. Pesan promo (sewa mobil + download app) perlu terbaca dalam hitungan detik oleh orang yang sedang lewat.',
                    'solution' => 'Saya mengunci warna identitas dan logo clearance TRAC, lalu memakai palet festival hanya sebagai aksen. Satu headline per media, info promo di zona pandang mata, dan semua aset (tenda 3x3 m, standing banner 60x160 cm, flyer, hangtag) memakai sistem yang sama supaya booth terlihat utuh dari kejauhan.',
                    'result' => 'Seluruh aset mengikuti standar visual brand TRAC (warna, logo clearance, hierarki informasi) dan diserahkan dalam format siap produksi untuk promosi lapangan di Lalala Festival 2025.', // TODO: tambahkan angka nyata (reach, engagement, pengunjung booth) bila tersedia
                ],
                'title' => 'TRAC Astra (Lalala Festival 2025) - Key Visual & Materi Booth 3x3M',
                'category' => 'graphic',
                'category_label' => 'Key Visual & Materi Booth',
                'action_type' => 'modal',
                'modal_target' => '#tracAstraDemoModal',
                'btn_text' => 'Lihat Galeri Aset & Booth TRAC Astra',
                'btn_icon' => 'fa-images',
                'image' => asset('images/trac_tenda_booth.webp'),
                'is_featured' => true,
                'grid_class' => 'col-12',
                'card_layout' => 'featured',
                'short_desc' => 'Materi branding event booth TRAC (Astra) untuk Lalala Festival 2025: tenda booth 3x3 meter, standing banner promosi, meja registrasi & branding, serta hangtag merchandise berpedoman pada brand guideline resmi Astra.',
                'full_desc' => 'Perancangan materi 3D Spatial & POSM event fisik berskala 3x3 meter serta key visual digital untuk aktivasi brand TRAC (Member of Astra) pada Lalala Festival 2025. Mengintegrasikan brand guidelines resmi TRAC Astra Group (warna identitas brand, logo clearance, dan hierarki informasi promo) dengan palet dinamis festival publik.',
                'tags' => ['Photoshop', 'Illustrator'],
                'accent' => '#E36B32',
                'gallery_items' => [
                    [
                        'id' => 'trac-tenda',
                        'title' => 'Tenda Booth TRAC (3x3 M)',
                        'category' => 'Spatial & Event Booth',
                        'image' => asset('images/trac_tenda_booth.webp'),
                        'desc' => 'Desain spatial 3D mockup booth resmi TRAC untuk aktivasi offline Lalala Festival 2025, lengkap dengan spesifikasi teknis 3x3 M.'
                    ],
                    [
                        'id' => 'trac-standing-banner',
                        'title' => 'Standing Banner TRACtoGo Promo',
                        'category' => 'Print Collateral / POSM',
                        'image' => asset('images/trac_standing_banner.webp'),
                        'desc' => 'Materi promosi cetak ukuran 60x160 cm dengan hierarki informasi promo sewa mobil & download app.'
                    ],
                    [
                        'id' => 'trac-kv-pantai',
                        'title' => 'Key Visual: Teman di Setiap Kilometer',
                        'category' => 'Creative Photo Manipulation',
                        'image' => asset('images/trac_key_visual_pantai.webp'),
                        'desc' => 'Digital photo compositing efek 3D pop-out smartphone menghubungkan suasana penat kantor menuju liburan santai di pantai.'
                    ],
                    [
                        'id' => 'trac-promo-booth',
                        'title' => 'Flyer & Aktivasi Booth Promo',
                        'category' => 'Event Promo & Merchandising',
                        'image' => asset('images/trac_promo_booth.webp'),
                        'desc' => 'Desain materi promosi aktivasi booth dengan showcase merchandise kit dan voucher rental mobil.'
                    ]
                ]
            ],

            // =========================================================================
            // BARIS 2: PROJECT TRAVELOKA (2 GRID) & DRP OUTSTANDING TEENS (1 GRID)
            // =========================================================================
            [
                'id' => 'proj-traveloka',
                'case_study' => [
                    'context' => 'Proyek konsep mandiri (self-initiated), bukan pekerjaan klien dan tidak dipublikasikan oleh Traveloka. Saya membuat seri tiga key visual feed Instagram bertema perjalanan untuk melatih penerapan identitas brand besar dalam satu kampanye.',
                    'problem' => 'Feed travel di media sosial penuh foto destinasi yang mirip satu sama lain. Visual harus menghentikan scroll sekaligus mengarahkan orang ke aplikasi, bukan sekadar memamerkan pemandangan.',
                    'solution' => 'Saya menjadikan aplikasi sebagai pusat cerita: smartphone dengan UI Traveloka sebagai pintu ke destinasi, elemen 3D pop-out keluar dari frame, dan headline pendek bernada percakapan. Biru Traveloka dijaga konsisten agar ketiganya terbaca sebagai satu seri.',
                    'result' => 'Tiga visual dengan satu sistem visual yang konsisten, menunjukkan cara saya menerjemahkan identitas brand yang sudah ada ke format kampanye media sosial.',
                ],
                'title' => 'Traveloka Campaign Visuals (Proyek Konsep) - Social Media Key Visual',
                'category' => 'graphic',
                'category_label' => 'Proyek Konsep · Social Media Campaign',
                'action_type' => 'modal',
                'modal_target' => '#travelokaDemoModal',
                'btn_text' => 'Lihat Galeri Traveloka (3 Feed + 2 Story)',
                'btn_icon' => 'fa-images',
                'image' => asset('images/traveloka_pergi_kapan_saja.webp'),
                'is_featured' => false,
                'grid_class' => 'col-lg-8',
                'card_layout' => 'horizontal',
                'short_desc' => 'Tiga seri key visual kampanye media sosial Traveloka resolusi tinggi (feed 1:1): photo compositing smartphone 3D pop-out, jendela pesawat Raja Ampat, dan rekomendasi wisata akhir tahun.',
                'full_desc' => 'Perancangan tiga seri key visual sosial media bertema kampanye perjalanan Traveloka pada artboard feed 1:1. Setiap desain mengaplikasikan teknik photo compositing realistis tingkat lanjut, konsistensi palet biru korporat Traveloka, hierarki tipografi bersih, serta integrasi elemen UI mockup smartphone untuk memperkuat pesan brand.',
                'tags' => ['Photoshop', 'Photo Compositing', 'Feed 1:1'],
                'accent' => '#0064D2',
                'gallery_items' => [
                    [
                        'id' => 'traveloka-pergi-kapan-saja',
                        'title' => 'Key Visual: "Pergi Kapan Saja, Traveloka Aja"',
                        'category' => 'Photo Compositing & App Mockup',
                        'image' => asset('images/traveloka_pergi_kapan_saja.webp'),
                        'desc' => 'Key visual utama kampanye dengan teknik photo compositing: tangan memegang smartphone yang menampilkan UI Traveloka, dikelilingi pesawat, koper, dan paspor 3D pop-out. Tipografi headline besar berlapis bayangan memperkuat call-to-action download aplikasi.'
                    ],
                    [
                        'id' => 'traveloka-yang-lain-berangkat',
                        'title' => 'Key Visual: "Yang Lain Udah Berangkat, Kamu?"',
                        'category' => 'Conceptual Photo Manipulation',
                        'image' => asset('images/traveloka_yang_lain_berangkat.webp'),
                        'desc' => 'Konsep visual jendela pesawat sebagai frame untuk destinasi Raja Ampat, Papua. Koper putih dan pesawat berbentuk lengkungan dinamis keluar dari bingkai, menciptakan ilusi kedalaman 3D yang dramatis dengan langit biru cerah khas identitas Traveloka.'
                    ],
                    [
                        'id' => 'traveloka-rekomendasi-wisata',
                        'title' => 'Key Visual: "Rekomendasi Tempat Wisata Akhir Tahun"',
                        'category' => 'Photo Compositing & Lifestyle',
                        'image' => asset('images/traveloka_rekomendasi_wisata.webp'),
                        'desc' => 'Komposisi lifestyle fotografis: model memegang smartphone Traveloka dengan background split antara interior hotel mewah dan Machu Picchu Peru, dipersatukan oleh search bar rekomendasi wisata. Visual memperkuat pesan "semua perjalananmu dimulai dari satu genggaman".'
                    ],
                    [
                        'id' => 'traveloka-story-pergi',
                        'title' => 'Story 9:16: Pergi Kapan Saja, Traveloka Aja',
                        'category' => 'Instagram Story 9:16',
                        'image' => asset('images/traveloka_story_pergi.webp'),
                        'desc' => 'Adaptasi key visual ke format Story: headline di atas, ponsel di tengah, dan tombol unduh di bawah.'
                    ],
                    [
                        'id' => 'traveloka-story-berangkat',
                        'title' => 'Story 9:16: Yang Lain Udah Berangkat, Kamu?',
                        'category' => 'Instagram Story 9:16',
                        'image' => asset('images/traveloka_story_berangkat.webp'),
                        'desc' => 'Adaptasi ke format Story: jendela pesawat jadi pusat bidang vertikal, teks disusun di bawahnya.'
                    ]
                ]
            ],
            [
                'id' => 'proj-drp-social',
                'case_study' => [
                    'context' => 'DRP Outstanding Teens adalah komunitas remaja gereja yang aktif di Instagram dengan konten mingguan sejak 2023.',
                    'problem' => 'Konten mingguan mudah terasa monoton bagi audiens Gen-Z, sementara tema tahunan 2026 butuh identitas yang cukup kuat untuk dipakai sepanjang tahun.',
                    'solution' => 'Untuk feed mingguan saya sengaja berganti gaya (pop-comic, torn-paper, polaroid, halftone) sesuai topik. Untuk 2026 saya membangun identitas "The Chosen Generation" dengan tipografi retro-pop dan pita gradien, lalu menurunkannya ke flyer event seperti "Homecoming Worship Night".',
                    'result' => 'Komunitas punya arsip konten mingguan yang terbit konsisten dan satu identitas tahunan yang dipakai ulang di poster, flyer, dan aset pendukung.', // TODO: tambahkan angka nyata (reach, engagement, pengunjung booth) bila tersedia
                ],
                'title' => 'DRP Outstanding Teens - Social Media & Event Visuals',
                'category' => 'graphic',
                'category_label' => 'Desain Media Sosial & Acara',
                'action_type' => 'modal',
                'modal_target' => '#drpTeensDemoModal',
                'btn_text' => 'Lihat Galeri Feed DRP Teens',
                'btn_icon' => 'fa-images',
                'image' => asset('images/drp_teens_chosen_gen.webp'),
                'is_featured' => false,
                'grid_class' => 'col-lg-4',
                'card_layout' => 'vertical',
                'short_desc' => 'Identitas visual tahunan 2026 "The Chosen Generation", event flyer "Homecoming Worship Night", dan seri feed mingguan remaja beraksen tipografi retro-pop & fluid shapes.',
                'full_desc' => 'Perancangan identitas dan materi publikasi media sosial untuk komunitas remaja DRP Outstanding Teens (DOT Teens). Mengeksplorasi fleksibilitas gaya visual yang dinamis bagi Gen-Z: poster tema tahunan 2026 "The Chosen Generation" dengan tipografi retro-pop & fluid gradient ribbons, flyer event revival "Homecoming Worship Night 2026", serta arsip feed mingguan multi-gaya.',
                'tags' => ['Photoshop', 'Illustrator'],
                'accent' => '#E36B32',
                'gallery_items' => [
                    [
                        'id' => 'the-chosen-generation',
                        'title' => 'The Chosen Generation (Tema Tahunan 2026)',
                        'category' => 'Retro-Pop Typography & Fluid Shapes',
                        'image' => asset('images/drp_teens_chosen_gen.webp'),
                        'desc' => 'Eksplorasi visual tema tahunan 2026 memadukan tipografi sans-serif beraksen cut inline, pita fluida multi-warna gradien, badge tahun 2026, dan elemen retro starburst.'
                    ],
                    [
                        'id' => 'homecoming-worship-night',
                        'title' => 'Disciples Revival Night "Homecoming" 2026',
                        'category' => 'Event Flyer & Speaker Showcase',
                        'image' => asset('images/drp_teens_homecoming.webp'),
                        'desc' => 'Flyer publikasi ibadah kebangunan rohani remaja bersama Kak Gamma di ERC Sawangan, menampilkan warm lighting studio, tipografi brush ekspresif, dan aksen cutout poligon oranye.'
                    ],
                    [
                        'id' => 'flame-cross-mark',
                        'title' => 'Flame & Cross Pixel Art Graphic Mark',
                        'category' => 'Pixel Art & Geometric Brand Asset',
                        'image' => asset('images/drp_teens_flame_cross.webp'),
                        'desc' => 'Elemen grafis pendukung bertema revival berupa kobaran api bergaya pixel art 16-bit berpadu dengan radiant geometric shards dan simbol salib oranye minimalis.'
                    ],
                    [
                        'id' => 'self-improvement',
                        'title' => 'Self Improvement - Ka Kayla (8 Okt 2023)',
                        'category' => 'Pop-Art & Comic Grid Layout',
                        'image' => asset('images/drp_teens_self_improvement.webp'),
                        'desc' => 'Desain feed bernuansa komik dengan panel multi-frame, speech bubble, garis sunburst dinamis, serta tipografi judul 3D pop warna kuning cerah.'
                    ],
                    [
                        'id' => 'dependable',
                        'title' => 'Dependable - Ka Jonas (6 Ags 2023)',
                        'category' => 'Grunge Editorial & Tape Collage',
                        'image' => asset('images/drp_teens_dependable.webp'),
                        'desc' => 'Eksplorasi gaya ripped-paper dengan aksen lakban hitam, palet warna olive green maskulin, tipografi bold berlapis, dan kolase foto dokumentasi ibadah.'
                    ],
                    [
                        'id' => 'iman-pengharapan-kasih',
                        'title' => 'Iman, Pengharapan & Kasih - Ka Jonas (11 Jun 2023)',
                        'category' => 'Polaroid Frame & Paper Texture',
                        'image' => asset('images/drp_teens_iman_pengharapan_kasih.webp'),
                        'desc' => 'Komposisi bertingkat frame polaroid putih dengan bayangan realistis, tipografi handwriting doodle, latar biru bersih, dan kutipan ayat Mazmur 127:4.'
                    ],
                    [
                        'id' => 'jeremiah-gen',
                        'title' => 'Jeremiah Gen vs Everybody - Ka Kezia (7 Mei 2023)',
                        'category' => 'Street-Poster & Halftone Texture',
                        'image' => asset('images/drp_teens_jeremiah_gen.webp'),
                        'desc' => 'Desain poster sesi QnA remaja dengan palet kontras ungu dan kuning neon, efek robekan kertas grunge, dan tekstur halftone pada latar belakang jemaat.'
                    ],
                    [
                        'id' => 'merry-christmas',
                        'title' => 'Merry Christmas & Happy New Year',
                        'category' => 'Festive 3D Typography & Winter Art',
                        'image' => asset('images/drp_teens_merry_christmas.webp'),
                        'desc' => 'Visual ucapan Natal dan Tahun Baru bernuansa midnight blue elegan, tipografi 3D mewah dengan aksen emas, bintang bersinar, dan ilustrasi pohon cemara bersalju.'
                    ]
                ]
            ],

            // =========================================================================
            // BARIS 3: PINTARBACA (1 GRID), ERC SAWANGAN (1 GRID) & RITISTIC (1 GRID)
            // =========================================================================
            [
                'id' => 'proj-pintarbaca',
                'title' => 'Website Media Pembelajaran PintarBaca',
                'category' => 'uiux',
                'category_label' => 'Media Pembelajaran Interaktif',
                'action_type' => 'modal',
                'modal_target' => '#pintarBacaDemoModal',
                'btn_text' => 'Mainkan Demo PintarBaca',
                'btn_icon' => 'fa-gamepad',
                'image' => asset('images/pintarbaca_hero.webp'),
                'is_featured' => false,
                'grid_class' => 'col-lg-4 col-md-6',
                'card_layout' => 'vertical',
                'short_desc' => 'Media belajar membaca suku kata interaktif untuk anak usia dini dengan Laravel & Bootstrap. Tombol suku kata berukuran besar dengan kontras tinggi untuk kemudahan interaksi.',
                'full_desc' => 'PintarBaca dirancang khusus untuk mempermudah anak usia dini belajar membaca suku kata. Menggabungkan ilustrasi visual beresolusi tinggi, skema warna ceria, serta widget interaktif pembentuk kata.',
                'tags' => ['Laravel', 'Bootstrap', 'Figma'],
                'accent' => '#EA580C'
            ],
            [
                'id' => 'proj-erc',
                'title' => 'Website ERC Sawangan',
                'category' => 'uiux',
                'category_label' => 'Portal Web Komunitas',
                'action_type' => 'modal',
                'modal_target' => '#ercDemoModal',
                'btn_text' => 'Lihat Demo Portal Web',
                'btn_icon' => 'fa-globe',
                'image' => asset('images/erc_sawangan_hero.webp'),
                'is_featured' => false,
                'grid_class' => 'col-lg-4 col-md-6',
                'card_layout' => 'vertical',
                'short_desc' => 'Portal web komunitas ERC Sawangan. Jadwal ibadah dan warta mingguan disusun dalam layout responsif agar nyaman diakses jemaat dari berbagai ukuran layar.',
                'full_desc' => 'Perancangan antarmuka pengguna (UI/UX) untuk platform komunitas ERC Sawangan. Menampilkan jadwal ibadah, portal artikel warta mingguan, dan sistem navigasi yang rapi serta fully responsive.',
                'tags' => ['Laravel', 'Bootstrap', 'Figma'],
                'accent' => '#B45309'
            ],
            [
                'id' => 'proj-dot-web',
                'title' => 'Website DRP Outstanding Teens (DOT Platform)',
                'category' => 'uiux',
                'category_label' => 'Platform Web Komunitas Remaja',
                'action_type' => 'modal',
                'modal_target' => '#dotWebDemoModal',
                'btn_text' => 'Lihat Demo Platform DOT',
                'btn_icon' => 'fa-globe',
                'image' => asset('images/dot_platform_hero.webp'),
                'is_featured' => false,
                'grid_class' => 'col-lg-4 col-md-6',
                'card_layout' => 'vertical',
                'short_desc' => 'Platform digital komunitas remaja DRP Outstanding Teens: website publik, dashboard admin, dan manajemen cell (jadwal & dokumentasi) dalam satu ekosistem.',
                'full_desc' => 'Perancangan dan pembangunan platform web DRP Outstanding Teens (dotsawangan.com) yang menyatukan informasi komunitas, daftar cell, galeri, dan dashboard admin untuk mengelola aktivitas, jadwal cell, serta statistik.',
                'tags' => ['Figma', 'Tailwind CSS', 'React'],
                'accent' => '#7C3AED'
            ],
            [
                'id' => 'proj-ritistic',
                'case_study' => [
                    'context' => 'Ritistic Project adalah komunitas mahasiswa yang rutin butuh konten hari besar dan kartu profil anggota.',
                    'problem' => 'Desain dibuat oleh orang yang berbeda-beda, sehingga logo, warna, dan susunan nama sering tidak seragam antar unggahan.',
                    'solution' => 'Saya menetapkan palet warm terracotta, posisi logo tetap, dan grid tipografi nama untuk kartu profil. Poster hari besar (Sumpah Pemuda, Tahun Baru Islam) mengikuti aturan yang sama walau gaya ilustrasinya berbeda.',
                    'result' => 'Kartu profil disusun sebagai sistem modular: grid, posisi logo, dan gaya tipografi menjadi komponen tetap, sementara foto dan nama menjadi slot yang bisa diganti. Hasilnya, kartu anggota berikutnya dapat dibuat dari komponen yang sama dengan tampilan yang konsisten.', // TODO: tambahkan angka nyata (reach, engagement, pengunjung booth) bila tersedia
                ],
                'title' => 'Ritistic Project - Visual Communication & Social Media Branding',
                'category' => 'graphic',
                'category_label' => 'Identitas Visual & Desain Grafis',
                'action_type' => 'modal',
                'modal_target' => '#ritisticDemoModal',
                'btn_text' => 'Lihat Galeri Karya Ritistic',
                'btn_icon' => 'fa-images',
                'image' => asset('images/ritistic_sumpah_pemuda.webp'),
                'is_featured' => false,
                'grid_class' => 'col-lg-4 col-md-6',
                'card_layout' => 'vertical',
                'short_desc' => 'Seri poster peringatan hari besar dan kartu profil anggota dalam palet warm terracotta, menjaga konsistensi penempatan logo Ritistic dan hierarki tipografi.',
                'full_desc' => 'Produksi materi desain grafis multi-format untuk Ritistic Project. Proyek ini mencakup perancangan visual commemorative days (Hari Sumpah Pemuda 2024 bergaya retro-modern hand-drawn dan Hari Besar Tahun Baru Islam 1446 H), serta visual profiling anggota/mahasiswa dengan komposisi foto subjek, tipografi bold, dan ornamen buku ilustratif dengan konsistensi penempatan logo Ritistic.',
                'tags' => ['Illustrator', 'Photoshop'],
                'accent' => '#EA580C',
                'gallery_items' => [
                    [
                        'id' => 'sumpah-pemuda',
                        'title' => 'Hari Sumpah Pemuda 2024',
                        'category' => 'Commemorative Social Media Poster',
                        'image' => asset('images/ritistic_sumpah_pemuda.webp'),
                        'desc' => 'Desain feed Instagram dengan pendekatan ilustrasi garis hand-drawn, ornamen bendera merah putih bertekstur halftone, frame tepi organik, serta tipografi retro-modern.'
                    ],
                    [
                        'id' => 'tahun-baru-islam',
                        'title' => 'Tahun Baru Islam 1446 H / 2024',
                        'category' => 'Holiday Commemorative Visual',
                        'image' => asset('images/ritistic_tahun_baru_islam.webp'),
                        'desc' => 'Visual peringatan Tahun Baru Islam dengan perpaduan siluet arsitektur masjid berwarna emas hangat, elemen bedug dan ketupat, serta border ornamen geometris Islam simetris.'
                    ],
                    [
                        'id' => 'profiling-wida',
                        'title' => 'Visual Profiling: Nur Fitria (Wida)',
                        'category' => 'Member Profile Card Layout',
                        'image' => asset('images/ritistic_profiling_wida.webp'),
                        'desc' => 'Kartu profil mahasiswa Polimedia dengan teknik photo cutting jas almamater ungu, kontras tipografi nama bold warna oranye hangat, script handwriting accents, dan doodle background edukatif.'
                    ],
                    [
                        'id' => 'profiling-sukmawati',
                        'title' => 'Visual Profiling: Sukmawati (Ira)',
                        'category' => 'Member Profile Card Layout',
                        'image' => asset('images/ritistic_profiling_sukmawati.webp'),
                        'desc' => 'Sistem tata letak visual profil anggota Ritistic Project dengan konsistensi grid tipografi nama vertikal, ilustrasi buku di bagian bawah, serta penempatan handle media sosial di sudut kanan atas.'
                    ]
                ]
            ],

            [
                'id' => 'proj-estate',
                'case_study' => [
                    'context' => 'Konsep kampanye "Rawat Rumah Kita" untuk Estate Management Summarecon Bogor: gerakan warga memilah sampah (organik, anorganik, residu) mulai 2 Desember 2026.',
                    'problem' => 'Pesan pemilahan sampah mudah dianggap rumit dan membosankan, sementara materinya harus tersebar di banyak format sekaligus (poster, feed, story, banner web).',
                    'solution' => 'Saya memakai satu sistem visual: foto kawasan sebagai pembuka, headline dua warna (putih dan kuning), logo di kiri atas, serta kode warna tetap untuk tiga jenis sampah. Sistem yang sama diturunkan ke key visual, feed edukasi, teka-teki berhadiah, jadwal angkut (story), dan banner web.',
                    'result' => 'Satu paket 5 materi yang konsisten antar format dan siap dipakai untuk peluncuran kampanye. Ini proyek konsep untuk portofolio, bukan materi resmi Summarecon, jadi belum ada data hasil lapangan.',
                ],
                'title' => 'Rawat Rumah Kita - Kampanye Pilah Sampah Estate Management (Konsep)',
                'category' => 'graphic',
                'category_label' => 'Kampanye Edukasi Warga (Konsep)',
                'action_type' => 'modal',
                'modal_target' => '#estateDemoModal',
                'btn_text' => 'Lihat Galeri Kampanye',
                'btn_icon' => 'fa-images',
                'image' => asset('images/estate_kv_utama.webp'),
                'is_featured' => false,
                'grid_class' => 'col-lg-4 col-md-6',
                'card_layout' => 'vertical',
                'short_desc' => 'Proyek konsep kampanye pilah sampah warga untuk Estate Management: key visual, feed edukasi, teka-teki berhadiah, jadwal angkut (story), dan banner web dalam satu sistem visual.',
                'full_desc' => 'Konsep kampanye "Rawat Rumah Kita" untuk Estate Management Summarecon Bogor. Terdiri dari key visual utama, konten feed edukasi, teka-teki warga berhadiah, story jadwal angkut sampah, dan banner web dengan palet hijau tua dan kuning serta kode warna organik, anorganik, residu. Dibuat sebagai proyek portofolio, bukan materi resmi.',
                'tags' => ['Photoshop', 'Illustrator', 'Figma'],
                'accent' => '#2F6B3F',
                'gallery_items' => [
                    ['id' => 'estate-kv', 'title' => 'Key Visual: Rawat Rumah Kita', 'category' => 'Key Visual Poster A4', 'image' => asset('images/estate_kv_utama.webp'), 'desc' => 'Poster utama dengan foto gunung dan kawasan sebagai latar, headline dua warna, badge tanggal mulai, dan tiga chip kategori sampah.'],
                    ['id' => 'estate-pilah', 'title' => 'Pilah dari Rumah Sendiri', 'category' => 'Feed Instagram 4:5', 'image' => asset('images/estate_pilah_dari_rumah.webp'), 'desc' => 'Slide pembuka carousel edukasi: tiga tong sampah berwarna sebagai fokus, headline besar di area gelap bawah agar terbaca jelas.'],
                    ['id' => 'estate-teka-teki', 'title' => 'Teka-Teki Warga: Pilah Sampah', 'category' => 'Feed Interaktif 4:5', 'image' => asset('images/estate_teka_teki.webp'), 'desc' => 'Konten interaktif berhadiah Rp3 juta: kartu miring berisi teka-teki huruf untuk jenis sampah, jawaban lewat kolom komentar.'],
                    ['id' => 'estate-jadwal', 'title' => 'Jadwal Angkut Sampah', 'category' => 'Instagram Story 9:16', 'image' => asset('images/estate_jadwal_angkut.webp'), 'desc' => 'Story informatif: foto petugas angkut sebagai pembuka dan tiga kartu jadwal (Senin, Selasa, Rabu) berkode warna sesuai jenis sampah.'],
                    ['id' => 'estate-banner', 'title' => 'Banner Web Kampanye', 'category' => 'Banner Web 8:3', 'image' => asset('images/estate_banner_web.webp'), 'desc' => 'Banner lebar dengan panel hijau di kiri untuk teks dan foto lanskap di kanan, tombol tanggal mulai dan kontak info.'],
                ]
            ],

            // =========================================================================
            // BARIS 4: ELECCION WORSHIP (HALF GRID) & ANAK BERTANYA (HALF GRID)
            // =========================================================================
            [
                'id' => 'proj-eleccion',
                'title' => 'Video Editing: Eleccion Worship - Allah Roh Kudus',
                'category' => 'video',
                'category_label' => 'Editing Video Live Worship',
                'action_type' => 'video',
                'modal_target' => '#videoPlayerModal',
                'btn_text' => 'Tonton Video Eleccion Worship',
                'btn_icon' => 'fa-circle-play',
                'image' => asset('images/eleccion_worship_hero.webp'),
                'is_featured' => false,
                'grid_class' => 'col-lg-4 col-md-6',
                'card_layout' => 'video',
                'short_desc' => 'Editing video live worship multi-kamera di Premiere Pro dan After Effects. Pergantian sudut kamera mengikuti tempo lagu dengan pencahayaan sinematik yang seimbang.',
                'full_desc' => 'Produksi dan penyuntingan video live recording cover lagu "Allah Roh Kudus" oleh Eleccion Worship di Diwangkoro Music Production. Bertanggung jawab sebagai Videographer, Video Editor, dan Thumbnail Designer. Mengintegrasikan sinkronisasi multi-angle camera berdasarkan tempo lagu, penyesuaian mood lighting studio panggung bernuansa warm & cinematic, integrasi subtitle lirik dinamis, serta audio-visual mastering synchronization.',
                'video_url' => 'https://www.youtube.com/watch?v=skzC2-_f090',
                'video_embed_url' => 'https://www.youtube.com/embed/skzC2-_f090',
                'video_ratio' => '16:9 Full HD',
                'video_duration' => '04:39',
                'video_client' => 'Eleccion Worship (@eleccionworship2016)',
                'video_role' => 'Videographer, Video Editor & Thumbnail Designer',
                'video_workflow' => "1. Multicam Sync & Dynamic Angle Switching: Sinkronisasi waveform audio multi-kamera (Wide Stage, Vocalist Close-up, Guitarist, & Drummer).\n2. Cinematic Color Grading & Studio Mood: Pengolahan pencahayaan studio dengan LUT warm amber & deep contrast yang sinematik.\n3. Audio-Visual Mastering Alignment: Sinkronisasi rekaman visual dengan output master audio Diwangkoro Music Production.\n4. Kinetic Lyrics & Cover Thumbnail: Integrasi subtitle lirik terstruktur serta perancangan poster thumbnail YouTube dengan CTR tinggi.",
                'tags' => ['Premiere Pro', 'After Effects'],
                'accent' => '#C2410C'
            ],
            [
                'id' => 'proj-anak-bertanya',
                'title' => 'Video Editing: Anak Bertanya - Eps 1 (ERC Sawangan)',
                'category' => 'video',
                'category_label' => 'Video Edukasi Anak & Motion Graphic',
                'action_type' => 'video',
                'modal_target' => '#videoPlayerModal',
                'btn_text' => 'Tonton Video Anak Bertanya',
                'btn_icon' => 'fa-circle-play',
                'image' => asset('images/anak_bertanya_hero.webp'),
                'is_featured' => false,
                'grid_class' => 'col-lg-4 col-md-6',
                'card_layout' => 'video',
                'short_desc' => 'Video edukasi anak 10:49 di Premiere Pro & After Effects. Animasi teks kinetik dan balon kata ilustratif membantu menjaga fokus dan retensi anak.',
                'full_desc' => 'Penyuntingan program series edukasi rohani anak "Anak Bertanya" Episode 1: "Siapakah Yang Menciptakan Tuhan?" untuk El-Roi Kids Church - ERC Sawangan. Menggabungkan talkshow interaktif host & narasumber dengan motion graphics edukatif, kinetic text, visual bubble penjelas konsep, serta tata suara ceria dengan SFX komikal untuk menjaga retensi penonton anak dan keluarga.',
                'video_url' => 'https://www.youtube.com/watch?v=bF9YZt4dRGY',
                'video_embed_url' => 'https://www.youtube.com/embed/bF9YZt4dRGY',
                'video_ratio' => '16:9 Full HD',
                'video_duration' => '10:49',
                'video_client' => 'El-Roi Kids Church (ERC Sawangan)',
                'video_role' => 'Video Editor & Motion Designer',
                'video_workflow' => "1. Interactive Pacing & Retention Cut: Pacing editing dinamis dan jump-cut removal untuk mempertahankan retensi fokus anak-anak selama 10+ menit.\n2. Kinetic Motion Graphics & Word Bubble: Pembuatan animasi teks, pop-up icon ilustrasi, dan visual balloon penjelas poin-poin penting di After Effects.\n3. Comic Sound FX & BGM Layering: Penataan efek suara kartun lucu (pop, whoosh, ding) sinkron visual serta pemilihan musik latar ceria dan ramah anak.\n4. Visual Polish & Color Vibrance: Color grading terang, kontras seimbang, serta integrasi lower-thirds & branding El-Roi Kids Church yang konsisten.",
                'tags' => ['Premiere Pro', 'After Effects'],
                'accent' => '#D97706'
            ]
        ];

        // Urutan, label seragam "[Jenis pekerjaan] · [Status]", penanda Pilihan, dan blok konteks singkat.
        // Status hanya: Magang, Freelance, Organisasi, Proyek Konsep. "[ISI ...]" = menunggu diisi pemilik.
        $meta = [
            'proj-berries'        => ['Ilustrasi & Desain Media Sosial · Proyek Konsep', 'Ilustrasi, layout, dan copywriting (solo).', 'Mengubah satu detail kecil, biji stroberi, menjadi kampanye Natal utuh yang konsisten di ilustrasi, pola, feed, dan Story.'],
            'proj-othman'         => ['Desain Grafis & Media Sosial · Proyek Konsep', 'Konsep konten, desain feed, carousel, dan layout materi koleksi.', 'Menceritakan proses di balik kain setiap jaket dalam satu seri konten yang konsisten di banyak format.'],
            'proj-trac-astra'     => ['Key Visual & Materi Booth · Magang', 'Desainer key visual dan materi booth (tenda, standing banner, flyer, hangtag).', 'Patuh pada brand guideline Astra yang ketat, tapi tetap terbaca dalam hitungan detik di tengah visual festival yang ramai.'],
            'proj-traveloka'      => ['Kampanye Media Sosial · Proyek Konsep', 'Desainer key visual dan photo compositing (proyek mandiri).', 'Membuat feed travel yang menghentikan scroll dan mengarahkan orang ke aplikasi, bukan sekadar memamerkan pemandangan.'],
            'proj-avocado'        => ['Kampanye Media Sosial · Proyek Konsep', 'Desainer visual: poster, feed, banner, mockup aplikasi, dan animasi singkat.', 'Pesan resep baru harus langsung terbaca, dan satu visual harus bekerja di poster, feed, banner, dan tampilan aplikasi.'],
            'proj-ritistic'       => ['Identitas Visual & Desain Grafis · Freelance', 'Desainer grafis: poster hari besar dan kartu profil anggota.', 'Desain dibuat banyak orang, sehingga logo, warna, dan susunan nama sering tidak seragam antar unggahan.'],
            'proj-drp-social'     => ['Desain Media Sosial & Acara · Organisasi', 'Desainer media sosial dan identitas tahunan 2026.', 'Menjaga konten mingguan tidak monoton bagi audiens Gen-Z, sambil membangun identitas tahunan yang kuat.'],
            'proj-estate'         => ['Kampanye Edukasi Warga · Proyek Konsep', 'Perancang konsep dan desainer kampanye: poster, feed, story, banner web.', 'Pesan pilah sampah mudah dianggap rumit dan membosankan, sementara materinya harus tersebar di banyak format.'],
            'proj-pintarbaca'     => ['Media Pembelajaran Interaktif · Organisasi', 'Perancang UI dan pengembang web (Laravel, Bootstrap).', 'Membuat anak usia dini mudah berinteraksi dengan tombol suku kata yang besar dan berkontras tinggi.'],
            'proj-erc'            => ['Portal Web Komunitas · Organisasi', 'Perancang UI/UX dan pengembang web.', 'Jadwal ibadah dan warta mingguan harus nyaman diakses jemaat dari berbagai ukuran layar.'],
            'proj-dot-web'        => ['Platform Web Komunitas Remaja · Organisasi', 'Perancang dan pengembang platform web.', 'Menyatukan informasi komunitas, daftar cell, galeri, dan dashboard admin dalam satu platform.'],
            'proj-eleccion'       => ['Editing Video Live Worship · Organisasi', 'Videografer, editor video, dan desainer thumbnail.', 'Menyelaraskan pergantian multi-kamera dengan tempo lagu dan menjaga pencahayaan sinematik tetap seimbang.'],
            'proj-anak-bertanya'  => ['Video Edukasi Anak & Motion Graphic · Organisasi', 'Editor video dan motion designer.', 'Menjaga fokus dan retensi anak lewat video edukasi berdurasi 10:49.'],
        ];
        $order = array_flip(['proj-berries', 'proj-othman', 'proj-trac-astra', 'proj-traveloka', 'proj-avocado', 'proj-ritistic', 'proj-drp-social', 'proj-estate']);
        foreach ($projects as $i => &$p) {
            [$p['category_label'], $p['role'], $p['challenge']] = $meta[$p['id']];
            $p['pick'] = isset($order[$p['id']]) && $order[$p['id']] < 3;
            $p['_o'] = $order[$p['id']] ?? 100 + $i;
        }
        unset($p);
        usort($projects, fn ($a, $b) => $a['_o'] <=> $b['_o']);

        return view('portfolio.index', compact('bio', 'skills', 'experiences', 'certificates', 'projects'));
    }

    /**
     * Semua karya TRAC Astra (sumber tunggal untuk galeri pengalaman SERA & halaman /portfolio/trac-astra).
     * Tambah karya baru di sini: isi 'group', 'title', 'category', 'image', 'caption'.
     */
    private function tracWorks(): array
    {
        return [
            [
                'title' => 'Tenda Booth TRAC (3x3 M)',
                'group' => 'Event & Spatial',
                'category' => 'Spatial & Event Booth',
                'image' => asset('images/trac_tenda_booth.webp'),
                'caption' => 'Desain spatial 3D mockup booth resmi TRAC untuk event offline & shuttle stop, lengkap dengan spesifikasi teknis 3x3 M.'
            ],
            [
                'title' => 'Standing Banner TRACtoGo Promo',
                'group' => 'Print & POSM',
                'category' => 'Print Collateral / POSM',
                'image' => asset('images/trac_standing_banner.webp'),
                'caption' => 'Materi promosi cetak ukuran 60x160 cm (Albatross Dopp) dengan hierarki informasi promo sewa mobil & download app.'
            ],
            [
                'title' => 'Key Visual: Teman di Setiap Kilometer',
                'group' => 'Digital & Social',
                'category' => 'Creative Photo Manipulation',
                'image' => asset('images/trac_key_visual_pantai.webp'),
                'caption' => 'Digital photo compositing efek 3D pop-out smartphone menghubungkan suasana penat kantor menuju liburan santai di pantai.'
            ],
            [
                'title' => 'Flyer Event: Liburan Banyak Bonusnya',
                'group' => 'Print & POSM',
                'category' => 'Event Promo & Merchandising',
                'image' => asset('images/trac_promo_booth.webp'),
                'caption' => 'Desain aktivasi booth event dengan showcase merchandise kit resmi (lanyard, fan, tote bag) & voucher rental mobil.'
            ],
            [
                'title' => 'Seasonal Flyer: TRAC Holiday Gift',
                'group' => 'Kampanye Internal & Seasonal',
                'category' => 'Corporate Internal Campaign',
                'image' => asset('images/trac_holiday_gift.webp'),
                'caption' => 'Materi promosi libur Natal & Tahun Baru khusus karyawan Astra Group dengan metafora kado pita Menara Astra.'
            ],
            [
                'title' => 'Backdrop Stage: Sales Forum 2025',
                'group' => 'Event & Spatial',
                'category' => 'Spatial & Event Stage',
                'image' => asset('images/trac_sales_forum_backdrop.webp'),
                'caption' => 'Perancangan backdrop panggung modular Sales Forum 2025 di Crowne Plaza Bandung dengan tema retro-futuristic grid & skala teknis 1:10.'
            ],
            [
                'title' => 'Twibbon: Sales Forum 2025',
                'group' => 'Digital & Social',
                'category' => 'Event Branding & Engagement',
                'image' => asset('images/trac_sales_forum_twibbon.webp'),
                'caption' => 'Desain photo frame twibbon 1:1 untuk engagement media sosial peserta & karyawan Sales Forum TRAC 2025.'
            ],
            [
                'title' => 'Creative Poster: TRAC Christmas Tree (Red)',
                'group' => 'Kampanye Internal & Seasonal',
                'category' => 'Creative Concept / Social Media',
                'image' => asset('images/trac_christmas_red.webp'),
                'caption' => 'Desain poster ucapan Natal minimalis & cerdas: sorot lampu mobil putih membentuk siluet pohon natal berujung bintang.'
            ],
            [
                'title' => 'Creative Poster: SERA Christmas Tree (Red)',
                'group' => 'Kampanye Internal & Seasonal',
                'category' => 'Creative Concept / Social Media',
                'image' => asset('images/sera_christmas_red.webp'),
                'caption' => 'Ucapan Natal & Tahun Baru 2026 SERA: pohon natal dari pita kertas bayangan dengan lampu hias keemasan.'
            ],
            [
                'title' => 'Creative Poster: SERA Christmas Gift (White)',
                'group' => 'Kampanye Internal & Seasonal',
                'category' => 'Creative Concept / Social Media',
                'image' => asset('images/sera_christmas_white.webp'),
                'caption' => 'Versi terang: mobil menarik kertas sobek yang membuka tema Natal, dengan tipografi serif biru khas SERA.'
            ],
            [
                'title' => 'Creative Poster: IBID Christmas Tree (Green)',
                'group' => 'Kampanye Internal & Seasonal',
                'category' => 'Creative Concept / Social Media',
                'image' => asset('images/ibid_christmas_tree.webp'),
                'caption' => 'Visualisasi pohon natal kreatif tersusun dari tumpukan mobil lelang IBID (Member of Astra) bergradasi warna hijau festive.'
            ],
            [
                'title' => 'Ilustrasi SELOG Warehouse',
                'group' => 'Digital & Social',
                'category' => 'Ilustrasi Isometrik / Infografis',
                'image' => asset('images/selog_warehouse.webp'),
                'caption' => 'Ilustrasi isometrik layanan SELOG Warehouse: gudang, rak, forklift, dan armada trucking dalam satu tata kota, dengan palet biru-abu khas SELOG.'
            ],
            [
                'title' => 'Ilustrasi SELOG Shipping',
                'group' => 'Digital & Social',
                'category' => 'Ilustrasi Isometrik / Infografis',
                'image' => asset('images/selog_shipping.webp'),
                'caption' => 'Ilustrasi isometrik layanan SELOG Shipping: pelabuhan, kapal kontainer, crane, dan truk, sebagai seri pasangan dari visual SELOG Warehouse.'
            ],
            [
                'title' => 'Kalender 2026 "Empowerment": Cover',
                'group' => 'Print & POSM',
                'category' => 'Corporate Print / Kalender',
                'image' => asset('images/sera_kalender_cover_2026.webp'),
                'caption' => 'Cover kalender meja SERA 2026 bertema "Empowerment": angka 2026 dan "NEW YEAR" dalam tipografi 3D ekstrusi biru-oranye, dengan deretan logo TRAC, IBID, dan SELOG.'
            ],
            [
                'title' => 'Kalender 2026 "Empowerment": Lembar Januari',
                'group' => 'Print & POSM',
                'category' => 'Corporate Print / Kalender',
                'image' => asset('images/sera_kalender_januari_2026.webp'),
                'caption' => 'Lembar Januari 2026 dengan penanda hari (baik, biasa, kurang baik), keterangan aktivitas per tanggal, dan daftar hari libur nasional.'
            ]
        ];
    }

    public function othman()
    {
        return view('portfolio.othman');
    }

    public function berries()
    {
        return view('portfolio.berries');
    }

    public function trac()
    {
        $works = $this->tracWorks();
        return view('portfolio.trac', ['works' => $works, 'groups' => array_values(array_unique(array_column($works, 'group')))]);
    }
}
