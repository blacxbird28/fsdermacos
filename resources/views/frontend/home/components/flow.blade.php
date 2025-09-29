<div class="home__flow relative py-[50px] md:py-[80px]">
  <div class="container">
    <p class="home__flow-title text-primary-orange-100 text-[30px] text-center font-botera pb-5 md:text-[40px]">Alur Service Maklon</p>

    <div class="row justify-between pb-0 md:pb-5">
      <x-fs.flow 
        images="{{asset('/images/home-flow-1.png')}}"
        text="Konsultasi &amp; <br class='desktop-only' /> Negosiasi"
        number=1
      />
      
      <x-fs.flow 
        images="{{asset('/images/home-flow-2.png')}}"
        text="Kelengkapan<br class='desktop-only'/> Administrasi"
        number=2
      />
      
      <x-fs.flow 
        images="{{asset('/images/home-flow-3.png')}}"
        text="Pembuatan MOU"
        number=3
      />
    </div>

    
    <div class="row justify-between flex-col-reverse md:flex-row">
      
      <x-fs.flow 
        images="{{asset('/images/home-flow-6.png')}}"
        text="Produksi<br class='desktop-only'/> &amp; Pengiriman"
        number=6
      />

      <x-fs.flow 
        images="{{asset('/images/home-flow-5.png')}}"
        text="Notifikasi BPOM<br class='desktop-only'/> &amp; Halal"
        number=5
      />

      <x-fs.flow 
        images="{{asset('/images/home-flow-4.png')}}"
        text="Proses Desain Label"
        number=4
      />

    </div>
  </div>
</div>