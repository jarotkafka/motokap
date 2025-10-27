@extends('layout')

@section('content')
<section class="py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Tentang MotoKap</h1>
            <p class="text-xl text-gray-600">Platform jual beli kendaraan bekas terpercaya di Indonesia</p>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-8 mb-12">
            <div class="prose prose-lg max-w-none">
                <p class="text-gray-700 leading-relaxed mb-6">
                    MotoKap adalah platform jual beli kendaraan bekas terpercaya yang berkomitmen untuk memberikan pengalaman terbaik bagi para pecinta otomotif di Indonesia. Kami memahami bahwa membeli kendaraan bekas adalah investasi besar, oleh karena itu kami memastikan setiap kendaraan yang kami tawarkan telah melalui proses inspeksi ketat dan verifikasi yang menyeluruh.
                </p>

                <p class="text-gray-700 leading-relaxed mb-6">
                    Didirikan dengan visi untuk menciptakan ekosistem jual beli kendaraan yang transparan dan aman, MotoKap telah membantu ribuan orang menemukan kendaraan impian mereka. Kami percaya bahwa setiap orang berhak mendapatkan kendaraan berkualitas dengan harga yang terjangkau.
                </p>

                <h2 class="text-2xl font-semibold text-gray-900 mb-4">Mengapa Memilih MotoKap?</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div class="flex items-start">
                        <div class="bg-blue-100 rounded-full p-2 mr-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Kualitas Terjamin</h3>
                            <p class="text-gray-600">Setiap kendaraan melalui inspeksi menyeluruh sebelum dijual</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="bg-green-100 rounded-full p-2 mr-4">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Harga Kompetitif</h3>
                            <p class="text-gray-600">Penawaran harga terbaik dengan negosiasi transparan</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="bg-purple-100 rounded-full p-2 mr-4">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Layanan 24/7</h3>
                            <p class="text-gray-600">Tim support siap membantu kapan saja Anda butuhkan</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="bg-red-100 rounded-full p-2 mr-4">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Surat Lengkap</h3>
                            <p class="text-gray-600">Semua dokumen kendaraan tersedia dan terverifikasi</p>
                        </div>
                    </div>
                </div>

                <h2 class="text-2xl font-semibold text-gray-900 mb-4">Visi & Misi</h2>

                <div class="bg-gray-50 rounded-lg p-6 mb-6">
                    <h3 class="font-semibold text-gray-900 mb-2">Visi</h3>
                    <p class="text-gray-700">Menjadi platform jual beli kendaraan bekas terdepan di Indonesia yang memberikan kepercayaan dan kemudahan bagi semua pengguna.</p>
                </div>

                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="font-semibold text-gray-900 mb-2">Misi</h3>
                    <ul class="text-gray-700 list-disc list-inside space-y-1">
                        <li>Menyediakan platform yang aman dan transparan untuk jual beli kendaraan</li>
                        <li>Memastikan kualitas setiap kendaraan yang ditawarkan</li>
                        <li>Memberikan pelayanan prima kepada semua pelanggan</li>
                        <li>Mendorong pertumbuhan industri otomotif Indonesia</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
