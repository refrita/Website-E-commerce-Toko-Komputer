@extends('layouts.template')
@section('content')
<div class="container py-4">
  <h3 class="mb-4">Shopping Cart</h3>
  <div class="row">
    <div class="col col-md-8">
      @if(count($errors) > 0)
      @foreach($errors->all() as $error)
          <div class="alert alert-warning">{{ $error }}</div>
      @endforeach
      @endif
      @if ($message = Session::get('error'))
          <div class="alert alert-warning">
              <p>{{ $message }}</p>
          </div>
      @endif
      @if ($message = Session::get('success'))
          <div class="alert alert-success">
              <p>{{ $message }}</p>
          </div>
      @endif
      <div class="card card-modern">
        <div class="card-header font-weight-bold">
          Item
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Produk</th>
                  <th>Harga</th>
                  <th>Diskon</th>
                  <th>Qty</th>
                  <th>Subtotal</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                @foreach($itemcart->detail as $detail)
                <tr>
                  <td>
                  {{ $no++ }}
                  </td>
                  <td>
                  {{ $detail->produk->nama_produk }}
                  <br />
                  <small class="text-muted">{{ $detail->produk->kode_produk }}</small>
                  </td>
                  <td>
                  Rp. {{ number_format($detail->harga, 0, ',', '.') }}
                  </td>
                  <td>
                  Rp. {{ number_format($detail->diskon, 0, ',', '.') }}
                  </td>
                  <td>
                    <div class="btn-group" role="group">
                      <form action="{{ route('cartdetail.update',$detail->id) }}" method="post">
                      @method('patch')
                      @csrf()
                        <input type="hidden" name="param" value="kurang">
                        <button class="btn btn-primary btn-sm">
                        -
                        </button>
                      </form>
                      <button class="btn btn-outline-primary btn-sm" disabled="true">
                      {{ number_format($detail->qty, 0) }}
                      </button>
                      <form action="{{ route('cartdetail.update',$detail->id) }}" method="post">
                      @method('patch')
                      @csrf()
                        <input type="hidden" name="param" value="tambah">
                        <button class="btn btn-primary btn-sm">
                        +
                        </button>
                      </form>
                    </div>
                  </td>
                  <td>
                  Rp. {{ number_format($detail->subtotal, 0, ',', '.') }}
                  </td>
                  <td>
                  <form action="{{ route('cartdetail.destroy', $detail->id) }}" method="post" style="display:inline;">
                    @csrf
                    {{ method_field('delete') }}
                    <button type="submit" class="btn btn-sm btn-danger">
                      Hapus
                    </button>                    
                  </form>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <div class="col col-md-4">
      <div class="card card-modern">
        <div class="card-header font-weight-bold">
          Ringkasan
        </div>
        <div class="card-body">
          <table class="table">
            <tr>
              <td>No Invoice</td>
              <td class="text-right font-weight-bold">
                {{ $itemcart->no_invoice }}
              </td>
            </tr>
            <tr>
              <td>Subtotal</td>
              <td class="text-right">
                Rp. {{ number_format($itemcart->subtotal, 0, ',', '.') }}
              </td>
            </tr>
            <tr>
              <td>Diskon</td>
              <td class="text-right">
                Rp. {{ number_format($itemcart->diskon, 0, ',', '.') }}
              </td>
            </tr>
            <tr>
              <td><strong>Total</strong></td>
              <td class="text-right font-weight-bold text-primary">
                Rp. {{ number_format($itemcart->total, 0, ',', '.') }}
              </td>
            </tr>
          </table>
        </div>
        <div class="card-footer">
          <div class="row">
            <div class="col">
              <a href="{{ URL::to('checkout') }}" class="btn btn-primary btn-block">
                Checkout
              </a>
            </div>
            <div class="col">
              <form action="{{ url('kosongkan').'/'.$itemcart->id }}" method="post">
                @method('patch')
                @csrf()
                <button type="submit" class="btn btn-outline-danger btn-block">Kosongkan</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@push('styles')
<style>
  .card-modern {
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 14px 40px rgba(15, 76, 129, .10);
  }
</style>
@endpush
@endsection
