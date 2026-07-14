@extends('layouts.app')

@section('title', 'Portfolio')

@section('content')
    <x-navigation :sliders="[]" />

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 lg:pt-40 lg:pb-32 overflow-hidden bg-dark-900">
        <div class="absolute inset-0 bg-gradient-to-br from-dark-900 via-primary-900 to-dark-900"></div>
        <div class="absolute top-0 right-1/4 w-96 h-96 bg-primary-500 rounded-full blur-3xl opacity-20"></div>
        <div class="absolute bottom-0 left-1/4 w-80 h-80 bg-accent-500 rounded-full blur-3xl opacity-20"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center max-w-4xl mx-auto" data-aos="fade-up">
                <span class="inline-block px-4 py-2 rounded-full bg-white/20 backdrop-blur-sm text-white text-sm font-semibold mb-4" data-aos="fade-down">
                    Our Portfolio
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight" data-aos="fade-up" data-aos-delay="100">
                    Klien & Proyek Kami
                </h1>
                <p class="text-xl text-white/80 leading-relaxed" data-aos="fade-up" data-aos-delay="200">
                    Berikut adalah daftar klien dan mitra yang telah mempercayakan kebutuhan keamanan dan sistem mereka kepada kami
                </p>
            </div>
        </div>
    </section>

    <!-- Client Lists -->
    <section class="py-20 lg:py-24 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Factories & Warehouse -->
            <div class="mb-20" data-aos="fade-up">
                <div class="inline-flex items-center gap-3 px-5 py-2.5 bg-primary-50 rounded-full mb-8">
                    <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span class="text-primary-700 text-sm font-bold uppercase tracking-wider">Factories & Warehouse</span>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-x-6 gap-y-1.5">
                    @php
                        $factories = [
                            'PT. Kamadjadja Logistic Dc Banjarmasin',
                            'PT. Riung Mitra Lestrari Site Rantau',
                            'PT. Sarana Agro Mandiri KotaBaru',
                            'PT. Bina Sarana Sukses Samarinda',
                            'PT. Sinar Bintang Albar LIK Liang Anggang',
                            'PT. AKR Corporindo Tank Banjarmasin',
                            'PT. XL Axiata Regional Banjarmasin',
                            'PT. Indosat Tbk Msc Banjarmasin',
                            'PT. Mandiri Citra Bersama Kintap ( Amanah Group )',
                            'PT. Atri Logistic Banjarmasin (Atri Xpress)',
                            'PT. Globalindo Oil Mill Kapuas Kal-teng',
                            'PT. Asuransi Wahana Tata Banjarmasin',
                            'PT. Jamkrida Kalsel',
                            'PT. Global Indonesia Asia Sejahtera (GIAS)',
                            'PT. CSM Corporatama (Indorent)',
                            'PT. Demitra Karsa Perdana Jobsite Adaro Indonesia Tanjung',
                            'PT. Trijaya Rukun Abadi',
                            'PT. Multi Nitrotama Kimia Banjarmasin',
                            'PT. Bank Mega Tbk – Cab Banjarmasin, Lambung Mangkurat, A.Yani, Tanjung',
                            'PT. Kepid Technology Job Site Hasnur Group Tapin',
                            'PT. Bina San Prima Banjarmasin',
                            'SPBU PT. Lingkar Sakti Mas Basirih  ( 64.701.06 )',
                            'SPBU PT. Pulau Sari Cemerlang Tanah Laut',
                            'Workshop PT. Putra Sarana TransBorneo KM 17',
                            'Credit Union Sumber Rejeki Banjarmasin',
                            'CV. Doa Ibu Ekspedisi and Travel Banjarmasin & Muara Teweh',
                            'PT. SGS Indonesia Cab. Banjarmasin',
                            'PT. Fast Food Indonesia Tbk ( Gerai KFC KalselTeng )',
                            'Yulia Mini Market Kuripan Banjarmasin',
                            'Hotel Sampaga Teluk Dalam Banjarmasin',
                            'Olive Guest House Banjarmasin',
                            'Hotel & Resort Putri Duyung Pagatan – Tanah Bumbu',
                            'Novotel Syamsudin Noor Banjarmasin',
                            'Fave Hotel A.Yani Banjarbaru',
                            'PT. Barito Berlian Motor – Main Dealer Mitsubishi Banjarmasin',
                            'PT. Paz Ace Indonesia - Tanjung',
                            'Glow Supermarket',
                            'PT. Equatorial Bumi Persada (EBP Coal) Ampah –Kalteng',
                            'PT Dhanistha Surya Nusantara Muara Teweh – Kalteng',
                            'CV. Tani Abadi Borneo Banjarbaru',
                            'Aston Tanjung Hotel',
                            'Aka CLUB ASTON TANJUNG',
                            'PT. Sinar Alam Duta Perdana II ( Pangkalan Kuin )',
                            'PT. Duta Bahari Menara Line',
                            'PT. Sinar Niaga Sejahtera ( Garuda Food Depo Banjarmasin, Palangkaraya, Sampit )',
                            'PT Kobe Boga Utama ( Depo Banjarmasin )',
                            'Breadlife Banjarmasin Duta Mall & Banjarbaru Q Mall',
                            'Prima TV Banjarmasin',
                            'PT Multi Nitrotama Kimia Tbk',
                            'PT. Everbesindo Surya Jaya ( Everbest Dutamall Banjarmasin )',
                            'PT Central Mega Kencana (The Palace Jeweler Dutamall )',
                            'PT. Inetindo infocom ( Story-i Duta Mall )',
                            'CV. Roda Lintas Khaulistuwa ( Rodalink Banjarmasin )',
                            'PT. IDexpress Service Solution ( Banjarmasin, Banjarbaru, Palangkaraya, Sampit )',
                            'PT.Pelabuhan Nasional Santan Prima Bahari',
                            'PT. Santan Global Maritim',
                            'PT. Prima Armada Maritim',
                            'PT.Prima Karya Maritim',
                            'PT. Beruang Maritim Indonesia',
                            'PT. Global Arta Borneo',
                            'PT.Global Maritim Industri',
                            'PT. Tridaya Teknologi Prima',
                            'PT.Petro Andalan Nusantara',
                            'PT.Cipta Pernika Nusanatara Jakarta',
                            'PT.Binaga Karya Konstruksi',
                            'PT.Berkah Kalimantan Biomassa',
                            'PT.Nusantara Sportindo ( Store Adidas – Puma)',
                            'PT.Prestise Indojaya',
                            'PT. ATMOSTECH (Project CCTV Kopi Kenangan Banjarmasin - Banjarbaru)',
                            'PT. CKB LOGISTICS BANJARMASIN',
                        ];
                    @endphp

                    @foreach($factories as $client)
                        <div class="flex items-start gap-2 py-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-primary-500 mt-2 flex-shrink-0"></span>
                            <span class="text-xs md:text-sm text-dark-600 leading-relaxed">{{ $client }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Pemerintahan / Department / BUMN / BUMD -->
            <div data-aos="fade-up">
                <div class="inline-flex items-center gap-3 px-5 py-2.5 bg-accent-50 rounded-full mb-8">
                    <svg class="w-5 h-5 text-accent-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21l12-3 6-6-3-3-6 6-3 12zm0 0l-6-6 4-4 6 6-4 4z"/>
                    </svg>
                    <span class="text-accent-700 text-sm font-bold uppercase tracking-wider">Pemerintahan / BUMN / BUMD</span>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-x-6 gap-y-1.5">
                    @php
                        $pemerintahan = [
                            'Dinas Koperasi Dan Usaha Kecil Menengah Prov.Kalsel',
                            'Dinas pendapatan Daerah Prov Kalsel UPPD Samsat Pelaihari',
                            'Kementrian Hukum & HAM  ( Lapas Teluk Dalam Banjarmasin TA.2016 )',
                            'Kementrian Hukum & HAM  ( Lapas IIIA Tanjung - Tabalong TA.2017 )',
                            'Kementrian Hukum & HAM  ( Lapas IIA Narkotika Karang Intan TA.2017 )',
                            'Kementrian Hukum & HAM  ( Lapas IIA Pontianak TA.2018 )',
                            'Badan Keuangan Daerah Kota Banjarmasin',
                            'Dinas Lingkungan Hidup Kota Banjarmasin',
                            'Dinas Komunikasi Dan Informatika Kab.Kotabaru',
                            'Badan Kepegawaian Daerah Kota Banjarmasin',
                            'KC,KCP Dan ATM Bank Kalsel Syariah Banjarmasin, Banjarbaru, Pelaihari',
                            'PT. Bank Negara Indonesia (Persero), Tbk ( Kanwil Banjarmasin )',
                            'Bank Kalsel Kantor Cabang Dispenda Prov.Kalsel',
                            'Bank Tabungan Negara  Kanwil Banjarmasin',
                            'Bank Mandiri Syariah Batulicin',
                            'Badan Pertanahan Nasional Kab.Tanah Laut',
                            'SMA Muhammadiyah 2 Banjarmasin',
                            'Perum Bulog Divre Kalsel',
                            'Rumah Sakit Lanud Syamsudinnor Landasan Ulin',
                            'PT. Angkasa Pura Logistics Bandara Syamsudin Noor Banjarbaru',
                            'PT. Angkasa Pura Hotel Unit Bisnis Concordia Lounge Syamsudin Noor',
                            'Perpustakaan dan Aset Daerah Kab.Tanah Laut',
                            'Dinas Komunikasi & informatika Kab.Kotabaru',
                            'PT. Brantas Abipraya (Persero) Unit Proyek Bendungan Tapin',
                            'PT. Waskita Karya (Persero) Unit Proyek Irigasi Kab.HST',
                            'Kementrian Perhubungan Laut - Distrik Navigasi Banjarmasin',
                            'Kejaksaan Negeri Banjarbaru',
                            'Kejaksaan Tinggi Kalimantan Selatan',
                            'Politeknik Banjarmasin – Fakultas Ekonomi Bisnis',
                            'Loka Pengamanan Fasilitas Kesehatan Banjarbaru',
                            'Dinas Kesehatan Kab.Tanah Bumbu – Gudang Farmasi',
                            'RSUD ULIN DIVISI ORTHOPEDI FK.ULM',
                            'PT.Pertamina Patra Niaga – AFT Syamsudin Noor Banjarbaru',
                            'PT.Pertamina Patra Niaga – TBBM Depo Kuin Banjarmasin',
                        ];
                    @endphp

                    @foreach($pemerintahan as $client)
                        <div class="flex items-start gap-2 py-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-accent-500 mt-2 flex-shrink-0"></span>
                            <span class="text-xs md:text-sm text-dark-600 leading-relaxed">{{ $client }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </section>

    <!-- Foto Bukti Pengerjaan -->
    <section class="py-20 lg:py-24 bg-dark-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12" data-aos="fade-up">
                <span class="inline-block px-4 py-2 rounded-full bg-primary-100 text-primary-700 text-sm font-semibold mb-4">
                    Dokumentasi
                </span>
                <h2 class="text-3xl md:text-4xl font-bold text-dark-900">
                    Galeri Pengerjaan
                </h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4" data-aos="fade-up">
                @php
                    $galeri = [
                        'BUKTI 1.jpg', 'BUKTI 3.jpg', 'BUKTI 4.jpg', 'BUKTI 5.jpg',
                        'BUKTI 8.jpg', 'BUKTI 10.jpeg', 'BUKTI 11.jpeg', 'BUKTI 12.jpeg',
                    ];
                @endphp
                @foreach($galeri as $foto)
                    @if(file_exists(public_path('uploads/' . $foto)))
                    <div class="group relative aspect-video rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500">
                        <img src="{{ asset('uploads/' . $foto) }}"
                             alt="Dokumentasi"
                             class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-dark-900/0 group-hover:bg-dark-900/30 transition-colors duration-500"></div>
                    </div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 lg:py-32 relative overflow-hidden">
        <div class="absolute inset-0 gradient-bg"></div>
        <div class="absolute inset-0 bg-dark-900/80"></div>
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-primary-500 rounded-full blur-3xl opacity-30 animate-float"></div>
        <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-accent-500 rounded-full blur-3xl opacity-30 animate-float-delayed"></div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-dark border border-white/20 mb-6" data-aos="fade-down">
                <span class="w-2 h-2 bg-primary-400 rounded-full animate-pulse"></span>
                <span class="text-sm font-medium text-white/90">Have a Project?</span>
            </div>
            <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight" data-aos="fade-up" data-aos-delay="100">
                Let's Create Something <span class="gradient-text">Amazing</span>
            </h2>
            <p class="text-xl text-white/80 mb-10 leading-relaxed" data-aos="fade-up" data-aos-delay="200">
                Wujudkan ide proyek Anda bersama tim ahli kami.
            </p>
            <div class="flex flex-wrap justify-center gap-4" data-aos="fade-up" data-aos-delay="300">
                <a href="{{ route('contact') }}" class="group px-8 py-4 bg-gradient-to-r from-primary-500 to-accent-500 text-white font-semibold rounded-2xl hover:shadow-2xl hover:shadow-primary-500/30 transform hover:scale-105 transition-all duration-300 flex items-center gap-2">
                    <span>Hubungi Kami</span>
                    <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </section>

    <x-footer />
@endsection
