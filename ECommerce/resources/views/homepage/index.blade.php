@extends('layouts.template')

@push('styles')
<style>
  :root{
    --radius: 18px;
    --shadow: 0 14px 40px rgba(15, 76, 129, .10);
    --shadowHover: 0 20px 55px rgba(15, 76, 129, .16);
  }

  /* HERO / CAROUSEL */
  .hero-card{
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow);
    border: 1px solid rgba(20, 99, 255, .10);
  }
  .hero-carousel .carousel-item{
    height: 420px;
  }
  .hero-carousel .carousel-item img{
    height: 420px;
    width: 100%;
    object-fit: cover;
  }
  .hero-overlay{
    position:absolute;
    inset:0;
    background: linear-gradient(90deg, rgba(2,6,23,.60), rgba(2,6,23,.10));
  }
  .hero-caption{
    position:absolute;
    left: 24px;
    right: 24px;
    bottom: 24px;
    color:#fff;
    z-index: 2;
  }
  .hero-caption h2{
    font-weight: 800;
    letter-spacing: -.02em;
    margin-bottom: .25rem;
  }
  .hero-caption p{
    margin-bottom: 1rem;
    opacity: .9;
  }

  /* SECTION HEADER */
  .section-head{
    margin-top: 2.25rem;
    margin-bottom: 1rem;
  }
  .section-title{
    font-weight: 800;
    letter-spacing: -.02em;
    margin-bottom: .25rem;
  }
  .section-subtitle{
    color: #64748b;
    margin-bottom: 0;
  }

  /* MODERN CARD */
  .card-modern{
    border: 1px solid rgba(20, 99, 255, .10);
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: transform .2s ease, box-shadow .2s ease;
    height: 100%;
  }
  .card-modern:hover{
    transform: translateY(-4px);
    box-shadow: var(--shadowHover);
  }

  /* IMAGE RATIO (Bootstrap 4 friendly) */
  .media-4x3{
    position: relative;
    width: 100%;
    padding-top: 75%; /* 4:3 */
    background: #f1f5f9;
  }
  .media-4x3 img{
    position:absolute;
    inset:0;
    width:100%;
    height:100%;
    object-fit: cover;
  }

  /* BADGES */
  .badge-float{
    position:absolute;
    top: 14px;
    left: 14px;
    z-index: 2;
    border-radius: 999px;
    padding: .4rem .6rem;
  }

  /* PRODUCT */
  .product-name{
    font-weight: 700;
    margin-bottom: .35rem;
    color: #0f172a;
  }
  .product-meta{
    color:#64748b;
    font-size: .875rem;
  }
  .price{
    font-weight: 800;
    font-size: 1.05rem;
  }
  .price del{
    color:#94a3b8;
    font-weight: 600;
    margin-right: .35rem;
  }

  .btn-icon{
    width: 42px;
    height: 42px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius: 12px;
  }

  /* CATEGORY */
  .category-footer{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap: 10px;
  }
</style>
@endpush

@section('content')
<div class="container py-4 py-lg-5">

  {{-- HERO / SLIDER MODERN - Soal 1d: Slider diload dari Slideshow yang disimpan melalui admin --}}
  <div class="row">
    <div class="col-12">
      <div class="hero-card">
        <div id="carousel" class="carousel slide hero-carousel" data-ride="carousel">
          <ol class="carousel-indicators mb-0">
            @foreach($itemslide as $index => $slide)
            <li data-target="#carousel" data-slide-to="{{ $index }}" class="{{ $index == 0 ? 'active' : '' }}"></li>
            @endforeach
          </ol>

          <div class="carousel-inner">
            @forelse($itemslide as $index => $slide)
            <div class="carousel-item {{ $index == 0 ? 'active' : '' }} position-relative">
              <img src="{{ \Storage::url($slide->foto) }}" alt="{{ $slide->caption_title }}">
              <div class="hero-overlay"></div>
              <div class="hero-caption">
                <h2>{{ $slide->caption_title }}</h2>
                <p class="d-none d-md-block">{{ $slide->caption_content }}</p>
                <a href="#promo" class="btn btn-primary font-weight-bold">Lihat Promo</a>
                <a href="#terbaru" class="btn btn-outline-light ml-2 font-weight-bold">Produk Terbaru</a>
              </div>
            </div>
            @empty
            {{-- Fallback jika tidak ada data slideshow --}}
            <div class="carousel-item active position-relative">
              <img src="{{ asset('images/slide1.jpg') }}" alt="Slide 1">
              <div class="hero-overlay"></div>
              <div class="hero-caption">
                <h2>Belanja lebih cepat, tampil lebih rapi.</h2>
                <p class="d-none d-md-block">Slider dengan overlay</p>
                <a href="#promo" class="btn btn-primary font-weight-bold">Lihat Promo</a>
                <a href="#terbaru" class="btn btn-outline-light ml-2 font-weight-bold">Produk Terbaru</a>
              </div>
            </div>
            @endforelse
          </div>

          <a class="carousel-control-prev" href="#carousel" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
          </a>
          <a class="carousel-control-next" href="#carousel" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
          </a>
        </div>
      </div>
    </div>
  </div>

  {{-- KATEGORI - Soal 1a: Kategori Produk diload dari data kategori yang disimpan melalui admin --}}
  <div id="kategori" class="section-head">
    <div class="d-flex align-items-end justify-content-between flex-wrap">
      <div>
        <h2 class="section-title">Kategori Produk</h2>
        <p class="section-subtitle">Pilih kategori untuk melihat produk lebih cepat.</p>
      </div>
      <a href="{{ url('kategori') }}" class="btn btn-outline-primary btn-sm font-weight-bold">Lihat Semua</a>
    </div>
  </div>

  <div class="row">
    @forelse($itemkategori as $kategori)
    <div class="col-12 col-md-4 mb-4">
      <a href="{{ url('kategori/'.$kategori->slug_kategori) }}" class="text-decoration-none">
        <div class="card card-modern">
          <div class="media-4x3">
            @if($kategori->foto != null)
            <img src="{{ \Storage::url($kategori->foto) }}" alt="{{ $kategori->nama_kategori }}">
            @else
            <img src="{{ asset('images/slide1.jpg') }}" alt="{{ $kategori->nama_kategori }}">
            @endif
          </div>
          <div class="card-body">
            <div class="category-footer">
              <div>
                <div class="product-name mb-0">{{ $kategori->nama_kategori }}</div>
                <div class="product-meta">Lihat koleksi</div>
              </div>
              <span class="badge badge-light border">→</span>
            </div>
          </div>
        </div>
      </a>
    </div>
    @empty
    {{-- Fallback jika tidak ada data kategori --}}
    <div class="col-12 col-md-4 mb-4">
      <a href="{{ url('kategori/satu') }}" class="text-decoration-none">
        <div class="card card-modern">
          <div class="media-4x3">
            <img src="{{ asset('images/slide1.jpg') }}" alt="Kategori Pertama">
          </div>
          <div class="card-body">
            <div class="category-footer">
              <div>
                <div class="product-name mb-0">Kategori Pertama</div>
                <div class="product-meta">Lihat koleksi</div>
              </div>
              <span class="badge badge-light border">→</span>
            </div>
          </div>
        </div>
      </a>
    </div>
    @endforelse
  </div>

  {{-- PROMO - Soal 1c: Produk promo diload dari data yang disimpan melalui admin --}}
  <div id="promo" class="section-head">
    <div class="d-flex align-items-end justify-content-between flex-wrap">
      <div>
        <h2 class="section-title">Promo</h2>
        <p class="section-subtitle">Harga spesial—yang cepat yang dapat.</p>
      </div>
      <a href="{{ url('promo') }}" class="btn btn-outline-primary btn-sm font-weight-bold">Lihat Semua</a>
    </div>
  </div>

  <div class="row">
    @forelse($itempromo as $promo)
      <div class="col-12 col-md-4 mb-4">
        <div class="card card-modern">
          <div class="position-relative">
            <span class="badge badge-danger badge-float">-{{ $promo->diskon_persen }}%</span>
            <a href="{{ url('produk/'.$promo->produk->slug_produk) }}">
              <div class="media-4x3">
                @if($promo->produk->foto != null)
                <img src="{{ \Storage::url($promo->produk->foto) }}" alt="{{ $promo->produk->nama_produk }}">
                @else
                <img src="{{ asset('images/slide3.jpg') }}" alt="{{ $promo->produk->nama_produk }}">
                @endif
              </div>
            </a>
          </div>

          <div class="card-body">
            <a href="{{ url('produk/'.$promo->produk->slug_produk) }}" class="text-decoration-none">
              <div class="product-name">{{ $promo->produk->nama_produk }}</div>
            </a>
            <div class="product-meta mb-3">★ 4.8 • Terjual 120+</div>

            <div class="d-flex align-items-center justify-content-between">
              <div class="price">
                <del>Rp. {{ number_format($promo->harga_awal, 0, ',', '.') }}</del>
                <span class="text-danger">Rp. {{ number_format($promo->harga_akhir, 0, ',', '.') }}</span>
              </div>
              <div class="d-flex">
                <button class="btn btn-light btn-icon border mr-2" aria-label="Wishlist">
                  <i class="far fa-heart"></i>
                </button>
                <a href="{{ url('produk/'.$promo->produk->slug_produk) }}" class="btn btn-primary font-weight-bold">
                  Tambah
                </a>
              </div>
            </div>

          </div>
        </div>
      </div>
    @empty
    {{-- Fallback jika tidak ada data promo --}}
    @php
      $promoProducts = [
        ['slug'=>'produk/satu','img'=>'images/slide3.jpg','name'=>'Produk Pertama','old'=>'Rp. 15.000,00','new'=>'Rp. 10.000,00','badge'=>'-33%'],
        ['slug'=>'produk/dua','img'=>'images/slide3.jpg','name'=>'Produk Kedua','old'=>'Rp. 15.000,00','new'=>'Rp. 10.000,00','badge'=>'-33%'],
        ['slug'=>'produk/tiga','img'=>'images/slide3.jpg','name'=>'Produk Ketiga','old'=>'Rp. 15.000,00','new'=>'Rp. 10.000,00','badge'=>'-33%'],
      ];
    @endphp
    @foreach($promoProducts as $p)
      <div class="col-12 col-md-4 mb-4">
        <div class="card card-modern">
          <div class="position-relative">
            <span class="badge badge-danger badge-float">{{ $p['badge'] }}</span>
            <a href="{{ url($p['slug']) }}">
              <div class="media-4x3">
                <img src="{{ asset($p['img']) }}" alt="{{ $p['name'] }}">
              </div>
            </a>
          </div>
          <div class="card-body">
            <a href="{{ url($p['slug']) }}" class="text-decoration-none">
              <div class="product-name">{{ $p['name'] }}</div>
            </a>
            <div class="product-meta mb-3">★ 4.8 • Terjual 120+</div>
            <div class="d-flex align-items-center justify-content-between">
              <div class="price">
                <del>{{ $p['old'] }}</del>
                <span class="text-danger">{{ $p['new'] }}</span>
              </div>
              <div class="d-flex">
                <button class="btn btn-light btn-icon border mr-2" aria-label="Wishlist">
                  <i class="far fa-heart"></i>
                </button>
                <a href="{{ url($p['slug']) }}" class="btn btn-primary font-weight-bold">
                  Tambah
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    @endforeach
    @endforelse
  </div>

  {{-- TERBARU - Soal 1b: Produk diload dari produk yang disimpan melalui admin --}}
  <div id="terbaru" class="section-head">
    <div class="d-flex align-items-end justify-content-between flex-wrap">
      <div>
        <h2 class="section-title">Terbaru</h2>
        <p class="section-subtitle">Produk baru masuk—langsung cek.</p>
      </div>
      <a href="{{ url('produk') }}" class="btn btn-outline-primary btn-sm font-weight-bold">Lihat Semua</a>
    </div>
  </div>

  <div class="row">
    @forelse($itemproduk as $produk)
      <div class="col-12 col-md-4 mb-4">
        <div class="card card-modern">
          <div class="position-relative">
            <span class="badge badge-success badge-float">New</span>
            <a href="{{ url('produk/'.$produk->slug_produk) }}">
              <div class="media-4x3">
                @if($produk->foto != null)
                <img src="{{ \Storage::url($produk->foto) }}" alt="{{ $produk->nama_produk }}">
                @else
                <img src="{{ asset('images/slide2.jpg') }}" alt="{{ $produk->nama_produk }}">
                @endif
              </div>
            </a>
          </div>

          <div class="card-body">
            <a href="{{ url('produk/'.$produk->slug_produk) }}" class="text-decoration-none">
              <div class="product-name">{{ $produk->nama_produk }}</div>
            </a>
            <div class="product-meta mb-3">★ 4.7 • Terjual 30+</div>

            <div class="d-flex align-items-center justify-content-between">
              <div class="price">Rp. {{ number_format($produk->harga, 0, ',', '.') }}</div>
              <div class="d-flex">
                <button class="btn btn-light btn-icon border mr-2" aria-label="Wishlist">
                  <i class="far fa-heart"></i>
                </button>
                <a href="{{ url('produk/'.$produk->slug_produk) }}" class="btn btn-primary font-weight-bold">
                  Tambah
                </a>
              </div>
            </div>

          </div>
        </div>
      </div>
    @empty
    {{-- Fallback jika tidak ada data produk --}}
    @php
      $newProducts = [
        ['slug'=>'produk/satu','img'=>'images/slide2.jpg','name'=>'Produk Pertama','price'=>'Rp. 10.000,00'],
        ['slug'=>'produk/dua','img'=>'images/slide2.jpg','name'=>'Produk Kedua','price'=>'Rp. 10.000,00'],
        ['slug'=>'produk/tiga','img'=>'images/slide2.jpg','name'=>'Produk Ketiga','price'=>'Rp. 10.000,00'],
      ];
    @endphp
    @foreach($newProducts as $p)
      <div class="col-12 col-md-4 mb-4">
        <div class="card card-modern">
          <div class="position-relative">
            <span class="badge badge-success badge-float">New</span>
            <a href="{{ url($p['slug']) }}">
              <div class="media-4x3">
                <img src="{{ asset($p['img']) }}" alt="{{ $p['name'] }}">
              </div>
            </a>
          </div>
          <div class="card-body">
            <a href="{{ url($p['slug']) }}" class="text-decoration-none">
              <div class="product-name">{{ $p['name'] }}</div>
            </a>
            <div class="product-meta mb-3">★ 4.7 • Terjual 30+</div>
            <div class="d-flex align-items-center justify-content-between">
              <div class="price">{{ $p['price'] }}</div>
              <div class="d-flex">
                <button class="btn btn-light btn-icon border mr-2" aria-label="Wishlist">
                  <i class="far fa-heart"></i>
                </button>
                <a href="{{ url($p['slug']) }}" class="btn btn-primary font-weight-bold">
                  Tambah
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    @endforeach
    @endforelse
  </div>

  {{-- TENTANG TOKO --}}
  <div class="mt-4">
    <div class="card card-modern">
      <div class="card-body p-4 p-lg-5">
        <div class="row align-items-center">
          <div class="col-lg-8">
            <h4 class="section-title mb-2">Toko Online Sistem Informasi</h4>
            <p class="section-subtitle">
              Project Ecommerce menggunakan Laravel
            </p>
          </div>
          <div class="col-lg-4 text-lg-right mt-3 mt-lg-0">
            <a href="#" class="btn btn-outline-primary font-weight-bold">Baca Selengkapnya</a>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection
