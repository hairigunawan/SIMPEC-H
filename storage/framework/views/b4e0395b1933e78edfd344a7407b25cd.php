<section id="faq" class="bg-white px-5 py-24 sm:px-8 sm:py-32 lg:px-12">
    <div class="mx-auto max-w-[1440px]">
        <p class="section-label">Pertanyaan Umum</p>
        <div class="mt-8 grid gap-10 lg:grid-cols-[0.65fr_1.35fr] lg:gap-20">
            <div>
                <h2 class="max-w-md text-[clamp(2rem,4.5vw,4rem)] leading-[1.05] font-normal tracking-[-0.06em] text-ink">Yang ingin Anda ketahui.</h2>
                <div class="mt-8 flex flex-wrap gap-2 lg:flex-col lg:items-start" role="tablist" aria-label="Kategori pertanyaan">
                    <button type="button" class="faq-tab is-active" id="faq-tab-memulai" role="tab" aria-selected="true" aria-controls="faq-panel-memulai" data-faq-tab="memulai">Memulai</button>
                    <button type="button" class="faq-tab" id="faq-tab-pembayaran" role="tab" aria-selected="false" aria-controls="faq-panel-pembayaran" data-faq-tab="pembayaran" tabindex="-1">Pembayaran</button>
                    <button type="button" class="faq-tab" id="faq-tab-bagi-hasil" role="tab" aria-selected="false" aria-controls="faq-panel-bagi-hasil" data-faq-tab="bagi-hasil" tabindex="-1">Bagi Hasil</button>
                    <button type="button" class="faq-tab" id="faq-tab-notifikasi" role="tab" aria-selected="false" aria-controls="faq-panel-notifikasi" data-faq-tab="notifikasi" tabindex="-1">Notifikasi</button>
                    <button type="button" class="faq-tab" id="faq-tab-akun" role="tab" aria-selected="false" aria-controls="faq-panel-akun" data-faq-tab="akun" tabindex="-1">Akun &amp; Data</button>
                </div>
            </div>

            <div class="min-w-0">
                <div id="faq-panel-memulai" role="tabpanel" aria-labelledby="faq-tab-memulai" data-faq-panel="memulai">
                    <article class="faq-item">
                        <h3><button class="faq-question" type="button" aria-expanded="true" aria-controls="faq-answer-siapa" id="faq-question-siapa"><span>Siapa yang bisa menyewa?</span><span class="faq-plus" aria-hidden="true"></span></button></h3>
                        <div class="faq-answer" id="faq-answer-siapa" role="region" aria-labelledby="faq-question-siapa"><p>Petani di Desa Tungkaran, Panggung, Kramat, dan Penjaratan dapat mengajukan penyewaan Combine Harvester.</p></div>
                    </article>
                    <article class="faq-item">
                        <h3><button class="faq-question" type="button" aria-expanded="false" aria-controls="faq-answer-tarif" id="faq-question-tarif"><span>Berapa tarif sewanya?</span><span class="faq-plus" aria-hidden="true"></span></button></h3>
                        <div class="faq-answer" id="faq-answer-tarif" role="region" aria-labelledby="faq-question-tarif" hidden><p>Tarifnya Rp35.000 per karung (1 karung = 60 kg), dihitung dari jumlah karung hasil panen, bukan dari luas lahan.</p></div>
                    </article>
                </div>

                <div id="faq-panel-pembayaran" role="tabpanel" aria-labelledby="faq-tab-pembayaran" data-faq-panel="pembayaran" hidden>
                    <article class="faq-item">
                        <h3><button class="faq-question" type="button" aria-expanded="true" aria-controls="faq-answer-bayar" id="faq-question-bayar"><span>Kapan bayar dan lewat apa?</span><span class="faq-plus" aria-hidden="true"></span></button></h3>
                        <div class="faq-answer" id="faq-answer-bayar" role="region" aria-labelledby="faq-question-bayar"><p>Pembayaran dilakukan setelah panen, melalui QRIS atau Virtual Account yang diproses melalui Midtrans.</p></div>
                    </article>
                    <article class="faq-item">
                        <h3><button class="faq-question" type="button" aria-expanded="false" aria-controls="faq-answer-mobilisasi" id="faq-question-mobilisasi"><span>Apakah ada biaya mobilisasi terpisah?</span><span class="faq-plus" aria-hidden="true"></span></button></h3>
                        <div class="faq-answer" id="faq-answer-mobilisasi" role="region" aria-labelledby="faq-question-mobilisasi" hidden><p>Tidak. Biaya mobilisasi tidak ditagihkan terpisah kepada petani dan sudah termasuk bagian Desa.</p></div>
                    </article>
                </div>

                <div id="faq-panel-bagi-hasil" role="tabpanel" aria-labelledby="faq-tab-bagi-hasil" data-faq-panel="bagi-hasil" hidden>
                    <article class="faq-item">
                        <h3><button class="faq-question" type="button" aria-expanded="true" aria-controls="faq-answer-bagi" id="faq-question-bagi"><span>Bagaimana pembagian hasilnya?</span><span class="faq-plus" aria-hidden="true"></span></button></h3>
                        <div class="faq-answer" id="faq-answer-bagi" role="region" aria-labelledby="faq-question-bagi"><p>Per karung: Pengawas Rp2.000, Operator Rp5.000, Pembantu Operator Rp4.000, dan kas Desa Rp24.000.</p></div>
                    </article>
                </div>

                <div id="faq-panel-notifikasi" role="tabpanel" aria-labelledby="faq-tab-notifikasi" data-faq-panel="notifikasi" hidden>
                    <article class="faq-item">
                        <h3><button class="faq-question" type="button" aria-expanded="true" aria-controls="faq-answer-notifikasi" id="faq-question-notifikasi"><span>Notifikasi dikirim melalui apa?</span><span class="faq-plus" aria-hidden="true"></span></button></h3>
                        <div class="faq-answer" id="faq-answer-notifikasi" role="region" aria-labelledby="faq-question-notifikasi"><p>Informasi persetujuan sewa dan rincian pembayaran dikirim melalui WhatsApp.</p></div>
                    </article>
                </div>

                <div id="faq-panel-akun" role="tabpanel" aria-labelledby="faq-tab-akun" data-faq-panel="akun" hidden>
                    <article class="faq-item">
                        <h3><button class="faq-question" type="button" aria-expanded="true" aria-controls="faq-answer-data" id="faq-question-data"><span>Data apa yang diminta saat daftar?</span><span class="faq-plus" aria-hidden="true"></span></button></h3>
                        <div class="faq-answer" id="faq-answer-data" role="region" aria-labelledby="faq-question-data"><p>Data yang diminta adalah nama, NIK, alamat, dan nomor HP. Tidak perlu mengunggah foto KTP.</p></div>
                    </article>
                </div>
            </div>
        </div>
    </div>
</section>
<?php /**PATH C:\Users\MyBook Hype\SIMPEC-H\resources\views/landing/faq.blade.php ENDPATH**/ ?>