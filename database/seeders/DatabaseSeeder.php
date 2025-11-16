<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Kelas;
use App\Models\InfaqGedung;
use App\Models\Spp;
use App\Models\Siswa;
use App\Models\Pembayaran;
use App\Models\AngsuranInfaq;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Clear existing data
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        User::truncate();
        Kelas::truncate();
        InfaqGedung::truncate();
        Spp::truncate();
        Siswa::truncate();
        Pembayaran::truncate();
        AngsuranInfaq::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Seed Users
        $this->seedUsers();
        
        // Seed Kelas
        $kelasIds = $this->seedKelas();
        
        // Seed Infaq Gedung
        $infaqIds = $this->seedInfaqGedung();
        
        // Seed SPP
        $this->seedSpp($kelasIds);
        
        // Seed Siswa
        $this->seedSiswa($kelasIds, $infaqIds);
        
        // Seed Pembayaran
        // $this->seedPembayaran();
        
        // Seed Angsuran Infaq
        $this->seedAngsuranInfaq();
    }

    protected function seedUsers()
    {
        User::create([
            'name' => 'Admin SPP',
            'email' => 'admin@spp.com',
            'password' => Hash::make('admin'),
            'level' => 'admin',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        User::create([
            'name' => 'Petugas SPP',
            'email' => 'petugas@spp.com',
            'password' => Hash::make('petugas'),
            'level' => 'petugas',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
    }

    protected function seedKelas()
    {
        $kelas = [
            [
                'nama_kelas' => 'TK',
                'has_konsumsi' => false,
                'has_fullday' => false
            ],
            [
                'nama_kelas' => '1',
                'has_konsumsi' => false,
                'has_fullday' => false
            ],
            [
                'nama_kelas' => '1A',
                'has_konsumsi' => false,
                'has_fullday' => false
            ],
            [
                'nama_kelas' => '1B',
                'has_konsumsi' => false,
                'has_fullday' => false
            ],
            [
                'nama_kelas' => '2',
                'has_konsumsi' => false,
                'has_fullday' => false
            ],
            [
                'nama_kelas' => '2A',
                'has_konsumsi' => false,
                'has_fullday' => false
            ],
            [
                'nama_kelas' => '2B',
                'has_konsumsi' => false,
                'has_fullday' => false
            ],
            [
                'nama_kelas' => '3',
                'has_konsumsi' => false,
                'has_fullday' => false
            ],
            [
                'nama_kelas' => '3A',
                'has_konsumsi' => false,
                'has_fullday' => false
            ],
            [
                'nama_kelas' => '3B',
                'has_konsumsi' => false,
                'has_fullday' => false
            ],
            [
                'nama_kelas' => '4',
                'has_konsumsi' => false,
                'has_fullday' => false
            ],
            [
                'nama_kelas' => '4A',
                'has_konsumsi' => false,
                'has_fullday' => false
            ],
            [
                'nama_kelas' => '4B',
                'has_konsumsi' => false,
                'has_fullday' => false
            ],
            [
                'nama_kelas' => '5',
                'has_konsumsi' => false,
                'has_fullday' => false
            ],
            [
                'nama_kelas' => '5A',
                'has_konsumsi' => false,
                'has_fullday' => false
            ],
            [
                'nama_kelas' => '5B',
                'has_konsumsi' => false,
                'has_fullday' => false
            ],
            [
                'nama_kelas' => '6',
                'has_konsumsi' => false,
                'has_fullday' => false
            ],
            [
                'nama_kelas' => '6A',
                'has_konsumsi' => false,
                'has_fullday' => false
            ],
            [
                'nama_kelas' => '6B',
                'has_konsumsi' => false,
                'has_fullday' => false
            ],
        ];

        $ids = [];
        foreach ($kelas as $data) {
            $kelas = Kelas::create($data);
            $ids[] = $kelas->id;
        }

        return $ids;
    }

    // protected function seedInfaqGedung()
    // {
    //     $infaq = [
    //         [
    //             'paket' => 'A',
    //             'nominal' => 1500000,
    //             'jumlah_angsuran' => 12,
    //             'nominal_per_angsuran' => 125000
    //         ],
    //         [
    //             'paket' => 'B',
    //             'nominal' => 1000000,
    //             'jumlah_angsuran' => 10,
    //             'nominal_per_angsuran' => 100000
    //         ],
    //         [
    //             'paket' => 'C',
    //             'nominal' => 800000,
    //             'jumlah_angsuran' => 8,
    //             'nominal_per_angsuran' => 100000
    //         ]
    //     ];

    //     $ids = [];
    //     foreach ($infaq as $data) {
    //         $infaq = InfaqGedung::create($data);
    //         $ids[] = $infaq->id;
    //     }

    //     return $ids;
    // }

    protected function seedSpp($kelasIds)
    {
        $tahun = date('Y');
        
        $sppData = [
            // TPA
            [
                'id_kelas' => $kelasIds[0], // TPA
                'nominal_spp' => 450000,
                'nominal_konsumsi' => null,
                'nominal_fullday' => null,
                'tahun' => $tahun
            ],
            // KBT
            [
                'id_kelas' => $kelasIds[1], // KBT
                'nominal_spp' => 110000,
                'nominal_konsumsi' => 70000,
                'nominal_fullday' => null,
                'tahun' => $tahun
            ],
            // TK A
            [
                'id_kelas' => $kelasIds[2], // TK A
                'nominal_spp' => 110000,
                'nominal_konsumsi' => 140000,
                'nominal_fullday' => null,
                'tahun' => $tahun
            ],
            // TK B
            [
                'id_kelas' => $kelasIds[3], // TK B
                'nominal_spp' => 110000,
                'nominal_konsumsi' => 140000,
                'nominal_fullday' => 125000,
                'tahun' => $tahun
            ]
        ];

        foreach ($sppData as $data) {
            Spp::create($data);
        }
    }

protected function seedSiswa($kelasIds, $infaqIds)
{
    // Pertama, dapatkan semua SPP yang sudah dibuat
    $sppTpa = Spp::where('id_kelas', $kelasIds[0])->first();
    $sppKbt = Spp::where('id_kelas', $kelasIds[1])->first();
    $sppTkA = Spp::where('id_kelas', $kelasIds[2])->first();
    $sppTkB = Spp::where('id_kelas', $kelasIds[3])->first();

$siswaRaw = [
    ['ADREENA MORENA SHAZHA', '3184179058', 'Pelok Sepur, Rt 13, Rw 05, Desa Bener, Kecamatan ngrampal, Kabupaten Sragen', '089522983558'],
    ['AELEASHA AZKA WIDIATMOKO', '3185679743', 'BUGEL', '085725318778'],
    ['AINAYYA FATHIYYATURAHMA', '3187363616', 'PEDAKAN RT 05/RW 02 BENER', '081326996573'],
    ['AQIB AR RAYAN', '3190155225', 'KEDUNGGANDU', ''],
    ['ARETHA SAFA MAHESWARI', '3184229982', 'TUNGGULSARI', '088227619959'],
    ['AZKAYRA HASNA NELIDA', '3187928028', 'PUNGREJO', ''],
    ['AZKIA NARALY BUDI SAIDA', '3180289445', 'BANGOAN', '082323449666'],
    ['AZZALEA YUMNA WIJAYANTO', '3192948045', 'JANGLOD', ''],
    ['AZZALFA AZKAYRA YAZNA WIDARTO', '3193273624', 'KARANGREJO', ''],
    ['FAJAR NURDIANSYAH ALFARIZKI', '3199349804', 'MANUKAN', '081315421520'],
    ['FARA FATHINA RAMADHANI', '3180660901', '-', ''],
    ['FARHANA KHOIRUNNISA', '3181022433', 'MURONG', ''],
    ['FATIH ALAFASY DEWA PRANATA', '3181989896', 'GONDANG BARU', '082142577877'],
    ['FELISHA FADIA HUSNA', '3189438824', 'WOTAN', ''],
    ['GIBRAN SURYA AHMAD', '3186409739', 'Dukuh Bener', ''],
    ['HAFIZHAH AZKADINA FADHILLA', '3182918201', 'WOTAN', ''],
    ['KHAYLA ALMIRA FIRDAUSI', '3186912146', 'KEREP', ''],
    ['LATHIFA FAKHIRAH HUMAIRO', '3199585992', 'GUMANTAR', ''],
    ['Lutfhy Rafassya Alfarizqi', '', 'Sidomulyo RT.46 RW.13', '089671027500'],
    ['MILLOVA ALHAFIZ', '3185610642', 'NGRINGIN', ''],
    ['MUHAMMAD AL RAFIF AMINUDIN', '3180678009', 'Jl.Penyu Sabia', ''],
    ['NAILA KHALISHA PUTRI', '3183225893', 'WOTAN', '085888125991'],
    ['NAREEN NATHANIA FARISYA', '3181668203', 'Dimoro', '082226260553'],
    ['NASHRUDIN ACHMAD RIFAI', '3194442799', 'Pedakan', ''],
    ['Shakila Aurora Pramana', '3185362871', 'Temuireng', '081229879659'],
    ['VALLERINE MEYSHA FAYYOLA', '3182519303', 'PAGAH LOR', '08213339980'],
    ['AHMAD ASYRAFI AL KAMIL', '3183932893', 'BENER', ''],
    ['ARKAN TAQI ZAYYAN WIDYATAMAKA', '3189628638', 'BETIS', ''],
    ['Arkha Naufal Alfaris', '3170084888', 'Tangen RT.3 RW.2', '082372443418'],
    ['ARTOMY RUNAKO JOFANDY', '3182157990', 'TUNGGULSARI', '081349708869'],
    ['ATHIFA NISSA SHAFANA', '3188998080', 'Maron', '082243898616'],
    ['AYSHA AILANI ARKA', '3180316796', 'Tunjungan Rt. 01', '085642017094'],
    ['AZKA AL KAHFI', '3187747575', 'KEDUNGGANDU', '088983760484'],
    ['AZKAYRA HAFIZAH KHAIRUNNISWAH', '3177206461', 'MARGOMULYO', '083865927740'],
    ['DAVIN RIDWAN MAULANA', '3171133061', 'KARANGMOJO', '0817442994'],
    ['DHAFITHA AZKA SALSABILLA', '3179524981', 'PALDAPLANG', ''],
    ['FIRNA AULIYA QURROTA AKYUN', '3177363747', 'NGROWO', ''],
    ['GAURI ALESHA SAMPURNA', '3182698160', 'Tangen', ''],
    ['KANAYA ZAHRA ARDHANI', '3179399874', 'BENERSARI', ''],
    ['KEN RAHAGI TSABBIT', '3185859274', 'PERUM DEMANGAN RESIDENCE NO 38', ''],
    ['MUHAMMAD NIZAM', '3173341722', 'WAREK', '085329902656'],
    ['QUARESMA KARIM DANENDRA', '3170591845', 'PEDAKAN', ''],
    ['SHIREENA ADORA CELLIE', '3172100277', 'KEBONROMO', ''],
    ['SYAKIRA AULIA HAFIZAH', '3177222917', 'MENTIR', '082333567701'],
    ['ZAKIYA NURIL AIN', '3181496852', 'Sendangapak', ''],
    ['Ahmad Fatih Maulana Aqil', '3170464391', 'Tunggulsari RT.31', '085742000008'],
    ['AKHTAR AL MALIK', '3185837712', 'GANDRUNG', ''],
    ['ANINDYA FARADISA NURYANTO', '3184439756', 'BADRAN', ''],
    ['AQEELA SHANUM MEYHARDA', '3176351192', 'Tunjungan', ''],
    ['ARVINO NAZRIL RASHAAD', '3186593878', 'PALDAPLANG', ''],
    ['AZKA MUAFA NURI', '3180295581', 'NGROWO', ''],
    ['BUNGA IZZATHY ALIFYA', '3175384944', 'PLUMBUNGAN INDAH', ''],
    ['Fatimah Hamani Hanun', '3177011920', 'Mageru RT.3 RW.1', '081329729109'],
    ['HAFIZ AL GHOZALI PURWA ADMAJA', '3189484867', 'PANGLE', ''],
    ['HAFIZAH RIZQI NURAZIZAH', '3170652073', 'PELOKKRAJAN', ''],
    ['HANUN AL MUAMMAR', '3182223362', 'NGAMPUNAN', ''],
    ['JENOE ATHAN RAGRA NAWAWI', '3177498004', 'MENTIR', '085600319150'],
    ['JIBRIL MALIK AR\'RAZIQ', '3178899411', 'PELOK SEPUR', ''],
    ['JIHAN ANDITYA PUTRI', '3173820865', 'WOTAN RT 02, BENER, NGRAMPAL', '0855642234880'],
    ['LADAR NAMJA', '3173850967', 'PAMPANG', '085733966281'],
    ['NABILA KHEYSA IQRY', '3179890939', 'JAMBU', ''],
    ['NAURA HASYA ANNA PRASETYA', '3176492707', 'NGARUM', '089522940711'],
    ['NAYLAAZKADINA PUTRI', '3178047288', 'KARANGREJO', '085330343911'],
    ['NERISA AURISVIA', '3173746799', 'NGABEAN', ''],
    ['Sabhira Zanitha Ramadhani', '3188666074', 'Kenatan RT.13 RW.4', '081229776437'],
    ['SEPTIAN NURHIDAYAT JATI', '3178135736', 'GERDU', '08156713791'],
    ['ADZANA SOFI RASYIQAH', '3161591506', '-', ''],
    ['AFDHALUL ARSYILLIO ILYASETIAWAN', '3173698299', 'NGABLAK', '082334044888'],
    ['AHMAD JOYO HADI WASESO', '3173332108', 'PLUMBUNGAN', ''],
    ['Ahmad Nur Setyawan', '3160114695', 'Gabus Kulon', '081329307205'],
    ['AISYAH NUR AMALI', '3168387680', 'GERDU', '085803235573'],
    ['ALIIFAH YUMNAA ASRA PUTRI', '3167376323', 'PAGAH KIDUL RT 31', '085334273790'],
    ['ALIKA MYESHA PUTRI SUSANTO', '3161016025', 'PUNGREJO', '081804538140'],
    ['Alvito Shaka Ramadhan', '3178552436', 'Sendang Mulyo', '087874725779'],
    ['ARFAN RAQILLA WIDYAKA', '3167578610', 'BENER', '082143049360'],
    ['ARVINO PUTRA DAPRISA', '3166761161', 'Mentir', '085877141110'],
    ['AUFA NIDA ZAKIYYA', '3177259849', 'Klego', '085200698866'],
    ['AYUDHITA KHANSA MAHESWARI', '3160682058', 'PONDOK', '087734049130'],
    ['BRILIAN RAIS RAJENDRA', '0164803461', '-', ''],
    ['CUANKY ATIFA MAHARANI', '3161515282', 'KARANGREJO', '085700010021'],
    ['DEFENDRA AZKA DINATA', '3166466750', 'BIBIS', '085852300351'],
    ['FATIMAH QONITA', '3176996065', 'NGROWO', '081229907500'],
    ['Febyna Azha Nur Afifah', '3178590833', 'Jl Poros DAyung', '081254601031'],
    ['HAISHA HANUM HANANIA', '3167734939', 'BAGAN', '085229777530'],
    ['Muhammad Arvino Nazril Musyaffa\'', '3172804077', 'Bener', '082135509366'],
    ['NARA ZUBAIDAH SETYAWAN', '3169771938', 'KARANGREJO', ''],
    ['ORLINDO ATTALA NIKO', '3162231493', 'Jenggrik', ''],
    ['RAFARDAN VERREL ALIANDO', '3169764100', 'PELOK KRAJAN', '082113739966'],
    ['RENDRA RANGGA ARDANA', '3167499029', 'GEGERSAPI', ''],
    ['Wahyu Al Rasyid Aminudin', '3177718713', 'Butuh', '082287551787'],
    ['WIONA LUTHFIA NUGRAHA', '3170105054', 'PELOK SEPUR', ''],
    ['ZULKARNAIN BUKHORI AL FARISI', '3169390850', 'BUGEL', '081779476598'],
    ['Adnan Juan Tri Hannanto', '3150456406', 'Kedunggandu', '081236326193'],
    ['AERILYN NATHANIA ARSITA', '3159827477', 'KLECO', '082241208022'],
    ['AFIKA MAISUN FIKRIA', '0156920891', 'WOTAN BENER', '088239026502'],
    ['AFKAR RAFA BAGUS SURYA PRAMANA', '0155407586', 'BULAKREJO', '0895421035672'],
    ['ALICIA AZZAHRA', '0167003485', 'MENTIR', '085713032215'],
    ['ARDIAZ SANDY PRADIPTA', '3152339778', 'TANGEN', ''],
    ['Arkan Adhiyatsa Izzatullah', '3155257760', 'Nglaran Rt:26', ''],
    ['Azkiya Yuriko', '3163453648', 'Klandungan Rt:9 Rw:5', ''],
    ['KAINAYYA BINAR WIDIATMOKO', '0138595088', 'PALDAPLANG ', '089513155558'],
    ['KARAISSA BRINA WIDIATMOKO', '0139749674', 'PALDAPLANG ', '082243119009'],
    ['KENDRA KALMA RASENDRIA', '0158717524', 'PEDAKAN', '085716222787'],
    ['Kinara Malaika Wibowo', '0159795455', 'Gunungsari Rt:1 Rw:1', ''],
    ['KINGFAZ ZAKARIYA AL RAZIQ', '3151320492', 'MADE WETAN', '085326522070'],
    ['MOHAMAD IZZAT FAIZ', '3156519897', 'NGROWO', '085865938139'],
    ['Muhammad Fadli Al Firdaus', '3161812067', 'Margomulyo', ''],
    ['Nora Sekar Ayu Kinasih', '0134197548', 'Baok Rt:25', ''],
    ['RINDU VARISHA ATMARINI', '0151782683', 'KARANGREJO', '085327561751'],
    ['Wafiq Azalea Arifah', '3154129837', 'Ngampunan Rt:23 Rw:6', ''],
    ['ADZKIA ZAHRA NOVEMIA', '3152330157', 'KEPOH', '081225948689'],
    ['ADZKIYA KAYLA FIRDAUSY', '0159064193', 'JL BLIMBING DAWUNG', '081226374898'],
    ['ALFARO HAFIZH PRABASWARA', '0152647580', 'PEDAKAN', '081329405045'],
    ['Anies Bi Ahmad Habibie', '3159686143', 'Sragen Manggis RT:12 RW:4', ''],
    ['ASWAD MA\'SUM ARFANDI', '3163452519', 'KARANGREJO', '081215263526'],
    ['Athala Fahlevi Isnawan', '3154625091', 'Kedungdowo Rt:8', ''],
    ['CATERINE MYEISHA ALFARIZQYA', '3158422784', 'SRIMULYO', '082137208535'],
    ['DRADJAT MALIK SUSENO', '3168311462', 'KARANGUDI', '082247072659'],
    ['MAHAMERU ARYA PRABU', '3155679227', 'GANDRUNG', '082338714043'],
    ['NABILLA AZZAHRA LATHIFA KHAIRUNISA', '3152124397', 'PERUM PERMATA ASRI B9', '085647317310'],
    ['Nadia Belva Syakira', '0162648788', 'Ngrowo Rt:2', ''],
    ['NAOKY DELLANO', '3156583055', 'MENTIR', '082229379280'],
    ['NAUFAL ABHINAYA PRATAMA', '0157061843', 'SRIMULYO', '088225384662'],
    ['NAUFAL LUQMAN ABIYYA', '3153187987', 'NGARUM', '081329325400'],
    ['PARI NUGROHO', '3156241410', 'JL BENER', '081393847600'],
    ['RAYHAN AZMI WIDYONO', '0159256346', 'GRIYA TAMAN SARI 2 NO A4', '085640070212'],
    ['Abidzar Reista Putra Al Qois', '0144652742', 'Bugel Rt:13', '085692776726'],
    ['AISHA SHAKILA HUMAIRA', '0143950983', 'WOTAN', '089673530150'],
    ['AQBAL ALFIANSYAH RISQIE ARIFA', '3140339828', 'MURONG RT 17', ''],
    ['Arsyad Aufatsani Al-Mujahid', '3141745419', 'Tangkil Rt:16 Rw:5', '081217372324'],
    ['Atalarik Tristan Al Hisyam', '0147061821', 'Kedung Banteng Rt:44', '081575249202'],
    ['Aysha Nisaka Nirmala Elyesia', '3156855826', 'Asem Jajar', '087836977669'],
    ['DEANDRA ERIN KANAYA WINARNO', '0147569832', 'JL KAYU MAS RAYA', '087730535672'],
    ['Dexa Azka Pradipta', '3145040537', 'Sogo Rt:8', '082112652515'],
    ['GABRIEL ALVIN HAFIDZ', '0142444427', 'ASRI', '085229678364'],
    ['HASNA ZAHWA SALSABILA', '0149475155', 'PRODADI', '082143049360'],
    ['JANEETA DHIA SYARAFANA PRIYANTO', '0159569921', 'JATISUMO', '082324255688'],
    ['KHANZA AQILLA SAPUTRI', '0158078853', 'PEDAKAN', '081392666524'],
    ['KUSUMA RAKA HARTANTO', '0148225333', 'KEREP', '083866073781'],
    ['LABIB NAFI\' ALGHIFARI', '0153241043', 'DEMAKAN', '082287905811'],
    ['MIREXKELL ZIDANE', '0148746642', 'PAMPANG', '085808727224'],
    ['MUHAMMAD NAUFAL AFKAR HIBATULLOH', '0159677885', 'PERUM PERMATA ASRI', '0895331245026'],
    ['NADINE KHAHIRA PURWANTO', '0146114604', 'KARANGREJO', '085867757925'],
    ['NAJIB QAREE HAFIZH', '0147431128', 'Sidomulyo', '089513201871'],
    ['NAUFAL DZAKY RAMADHAN', '0141976452', 'KEREP', '081329369690'],
    ['Naura Putri Elysia Azzahra', '3142907617', 'Sidodadi Rt:13', '081325719932'],
    ['NAYLA AFRA MUFLIHAH', '0149472066', 'PUNGREJO', '085290879012'],
    ['NIMAS AYU RAHMAPUTRI RAHARJO', '0138904878', 'GENTING', '089506145423'],
    ['Raihana Faezya Harumi Wijayanto', '3159284932', 'Kampung Perumahan Bayangkara Residence Block C.9, Candi Baru', '085741666543'],
    ['Rama Wijayanto', '0146128341', 'Bugel Rt:13', '082325423228'],
    ['RASYA ATHALLA AL FATIH', '0157838542', 'TEGAL SARI', '085293695668'],
    ['REIYAZKA ARDHANI SAPUTRO', '0142393207', 'GERDU', '08122576837'],
    ['RENO ANUGERAH SAPUTRA', '0131591856', 'KARANGREJO', '0895346286855'],
    ['VALENTINO AL GHAFFAAR', '0152818480', 'PADAPLANG', '081393092343'],
    ['Adhyastha Ahza Zulfadli', '0142256901', 'JL Harvard No. 46 Cimariuk', '081328763886'],
    ['ANDINA MAYUDA AMALIA', '0137598153', 'GERDU', '085803235573'],
    ['ANISA MEYLINDA PUTRI', '0141194475', 'KEDUNG PANAS', '082137261114'],
    ['AQILA FARRADINA PRAMUHADI', '0144192269', 'PELOK SEPUR', '085228424132'],
    ['ARIO KENZA', '0144336972', 'NGABLAK', '085647250868'],
    ['ARSEN AMMAR FIKRI', '3133442981', 'NGRINGIN', '081323086439'],
    ['ARSYAKA NAURA RABBANI', '3133499891', 'PERUM PAYUNG ASRI JL.PUDAK WANGI NO.5 RT:01 RW:01', '081329674227'],
    ['Azzahra Zildjian Yudityara', '0142282802', 'Kmbitin Raya', '082250188446'],
    ['ERLITA FATMAWATI AZIZAH', '0146438294', 'PLUMBON', '085728540029'],
    ['FAIHA AQUINA AL AWALIA', '0134047283', 'MADE WETAN', '085326522070'],
    ['FARAH ISNA NUR RAHMAH', '0131037063', 'MURONG', '085229802438'],
    ['Farahdilla Putri Tagala', '0134563811', 'Benersari', '081393390151'],
    ['FAUZAN AUFA AL HAFIZ', '0139930988', 'GADINGREJO', '085248064221'],
    ['IRVANO AKBAR OKTAVIAN', '0147474479', 'TANGEN', '082220742774'],
    ['JUNIOR YUSUF AR RAZIQ', '3149234186', 'PELOK SEPUR', '085244054388'],
    ['Maida Nafisah Khoirunnisa', '0136440246', 'Warek', '0895322205608'],
    ['NADHIFA AYU QANITA', '0148075410', 'DIMORO', '087737624947'],
    ['NAUFA AULIA ZAHRA', '0132098888', 'KARANGREJO', '085330343911'],
    ['RAZAAN AL FAYYADH', '0134824264', 'NGAMPUNAN', '081330891035'],
    ['RENATA ZALINDRA AWALIA ZAHRA', '0132079551', '-', '081249079796'],
    ['SAFIRA NURIN NABIHA', '3140413322', 'GEBANGANOM', '081229653222'],
    ['TATA ARYA SATYA AL AHSAN', '3135011496', 'GONDEKAN', '081330174922'],
    ['VANIA ATHALITA RIZQIA PUTRI', '0147745175', 'Kaswari', '085729619041'],
    ['WILLIAM ASYWA ASFA NUGRAHA', '0146767232', 'PELOKSEPUR', '081329514930'],
    ['ZAHRA NUR AQILAH', '0132870822', 'GADINGREJO', '081257593408'],
    ['ADELIA SALSABILA RAMADANI', '0135115984', 'KETEN', '085642221150'],
    ['AGHA ZULHILMI THABRANI', '0145834568', 'NGARUM', '082324634325'],
    ['ALBRAHAM DARREL AHNAFTA', '0132155544', 'BENER', '082144302596'],
    ['ALIYA MIFTAHUL MUSLIMAH', '3133816791', 'KARANGREJO', '082264635595'],
    ['ALYSSA SUKMA NAUFALIN FAIHA ALESHA', '0143409439', 'BR LUGLUG', '08112490188'],
    ['AMMARA AQILA JATI', '0138597805', 'WOTAN', '082223224829'],
    ['ANNISA DWI SUSILOWATI', '0141881079', 'NGARUM', '081225314595'],
    ['AQILA NAUFALIN ATHAYA', '0131469086', 'WOTAN', '088239026502'],
    ['ARFIAN FADHIL FAIRUZAKI WIDARTO', '0147722940', 'KARANGREJO', '085728787011'],
    ['ARSYIFA KAMILA SAPUTRI', '0135982809', 'WOTAN', '081215633621'],
    ['AUFAR RAKA BAGUS SURYA PRATAMA', '0136273942', 'BULAKREJO', '0895421035672'],
    ['AZKA SATRIA DERMAWAN', '0132407643', 'CENGKONG', '0895422639871'],
    ['DZAKIYY ATHARIZZ FIRDAUS', '0131827185', 'JL BLIMBING SAMBI', '081226374898'],
    ['FADHILA TAFANA PUTRI PRASETYO', '0143905207', 'WOTAN', '085725123465'],
    ['HAUZAN IRHAB NABIL', '3145480943', 'BIBIS RT:29', '08122805448'],
    ['IBN JALALUDDIN JABBAR', '3132904214', 'MURONG', '081228399553'],
    ['ILYAS AGA FAUZAN', '0135091332', 'WOTAN', '088239283970'],
    ['MUHAMMAD FAREL AULIA FIRDAUS', '0133851078', 'NGRAMPAL', '085292043896'],
    ['NABIL ABDILLAH MULYANTO', '3133735685', 'GROGOL RT:01 RW:03', '081217854662'],
    ['NAIMA ARDENA', '0146684757', 'BENER', '085293910700'],
    ['NARADIPA AHZA ABIMANYU', '0145639667', 'MARGOYOSO', '085234209505'],
    ['NAUFAL MUZZAKI CAHYONO', '0133312516', 'TUNGGULSARI', '087737624947'],
    ['OZY ADAM WILIAM', '3147047259', 'TANGEN RT:04', '085591134045'],
    ['PRAMESTI SEPTRIAWATI', '0134898092', 'KEDUGGANDU', '081329451021'],
    ['RAKHA ITSNAINI DZULFIQAR', '0142768651', 'JATISUMO', '082135573266']
];

$siswaData = [];
foreach ($siswaRaw as $index => $row) {
    $id = $index + 1;
    $kelas = null;
    if ($id >= 1 && $id <= 26) $kelas = 2;
    elseif ($id >= 27 && $id <= 45) $kelas = 5;
    elseif ($id >= 46 && $id <= 66) $kelas = 6;
    elseif ($id >= 67 && $id <= 92) $kelas = 7;
    elseif ($id >= 93 && $id <= 110) $kelas = 11;
    elseif ($id >= 111 && $id <= 126) $kelas = 12;
    elseif ($id >= 127 && $id <= 154) $kelas = 13;
    elseif ($id >= 155 && $id <= 179) $kelas = 17;
    elseif ($id >= 180 && $id <= 204) $kelas = 18;

    $siswaData[] = [
        'nama' => $row[0],
        'nisn' => $row[1],
        'alamat' => $row[2],
        'nomor_telp' => $row[3],
        'id_kelas' => $kelas
    ];
}

    foreach ($siswaData as $data) {
        Siswa::create($data);
    }
}

    // protected function seedPembayaran()
    // {
    //     $bulan = strtolower(Carbon::now()->format('F'));
    //     $tahun = Carbon::now()->year;
        
    //     // Pembayaran SPP TPA
    //     Pembayaran::create([
    //         'id_petugas' => 2, // Petugas
    //         'id_siswa' => 1, // Ananda TPA
    //         'jenis_pembayaran' => 'spp',
    //         'bulan' => $bulan,
    //         'tahun' => $tahun,
    //         'jumlah_bayar' => 450000,
    //         'is_lunas' => true,
    //         'tgl_bayar' => Carbon::now()->subDays(5)
    //     ]);

    //     // Pembayaran SPP + Konsumsi KBT
    //     Pembayaran::create([
    //         'id_petugas' => 2,
    //         'id_siswa' => 2, // Budi KBT
    //         'jenis_pembayaran' => 'spp',
    //         'bulan' => $bulan,
    //         'tahun' => $tahun,
    //         'jumlah_bayar' => 110000,
    //         'is_lunas' => true,
    //         'tgl_bayar' => Carbon::now()->subDays(3)
    //     ]);

    //     Pembayaran::create([
    //         'id_petugas' => 2,
    //         'id_siswa' => 2, // Budi KBT
    //         'jenis_pembayaran' => 'konsumsi',
    //         'bulan' => $bulan,
    //         'tahun' => $tahun,
    //         'jumlah_bayar' => 70000,
    //         'is_lunas' => true,
    //         'tgl_bayar' => Carbon::now()->subDays(3)
    //     ]);

    //     // Pembayaran Infaq Gedung
    //     Pembayaran::create([
    //         'id_petugas' => 2,
    //         'id_siswa' => 3, // Citra TK A
    //         'jenis_pembayaran' => 'infaq_gedung',
    //         'bulan' => $bulan,
    //         'tahun' => $tahun,
    //         'jumlah_bayar' => 1500000,
    //         'is_lunas' => false,
    //         'tgl_bayar' => Carbon::now()->subDays(1)
    //     ]);
    // }

    protected function seedAngsuranInfaq()
    {
// Angsuran untuk siswa dengan infaq gedung (5x dari 12x)
        for ($i = 1; $i <= 5; $i++) {
            AngsuranInfaq::create([
                'id_siswa' => 1, // Ananda TPA (Paket A)
                'angsuran_ke' => $i,
                'jumlah_bayar' => 125000,
                'tgl_bayar' => Carbon::now()->subMonths(6 - $i)
            ]);
        }

        // Angsuran untuk siswa lain (3x dari 10x)
        for ($i = 1; $i <= 3; $i++) {
            AngsuranInfaq::create([
                'id_siswa' => 2, // Budi KBT (Paket B)
                'angsuran_ke' => $i,
                'jumlah_bayar' => 100000,
                'tgl_bayar' => Carbon::now()->subMonths(4 - $i)
            ]);
        }
    }
}