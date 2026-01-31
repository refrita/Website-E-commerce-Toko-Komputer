@extends('layouts.template')
@section('content')
<div class="container py-4">
  <h3 class="mb-4">Alamat Pengiriman</h3>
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
          Daftar Alamat
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nama Penerima</th>
                  <th>Alamat</th>
                  <th>No Telp</th>
                  <th>Status</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                @php $no = 1; @endphp
                @foreach($itemalamatpengiriman as $alamat)
                <tr>
                  <td>{{ $no++ }}</td>
                  <td>{{ $alamat->nama_penerima }}</td>
                  <td>
                    {{ $alamat->alamat }}<br />
                    <small class="text-muted">
                      {{ $alamat->kelurahan }}, {{ $alamat->kecamatan }}<br />
                      {{ $alamat->kota }}, {{ $alamat->provinsi }} - {{ $alamat->kodepos }}
                    </small>
                  </td>
                  <td>{{ $alamat->no_tlp }}</td>
                  <td>
                    @if($alamat->status == 'utama')
                    <span class="badge badge-success">Utama</span>
                    @else
                    <span class="badge badge-secondary">Tidak</span>
                    @endif
                  </td>
                  <td>
                    @if($alamat->status != 'utama')
                    <form action="{{ route('alamatpengiriman.update', $alamat->id) }}" method="post" style="display:inline;">
                      @csrf
                      @method('patch')
                      <button type="submit" class="btn btn-sm btn-primary">
                        Jadikan Utama
                      </button>
                    </form>
                    @endif
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          {{ $itemalamatpengiriman->links() }}
        </div>
      </div>
    </div>
    <div class="col col-md-4">
      <div class="card card-modern">
        <div class="card-header font-weight-bold">
          Tambah Alamat Baru
        </div>
        <div class="card-body">
          <form action="{{ route('alamatpengiriman.store') }}" method="POST">
            @csrf
            <div class="form-group">
              <label>Nama Penerima</label>
              <input type="text" name="nama_penerima" class="form-control" required>
            </div>
            <div class="form-group">
              <label>No Telp</label>
              <input type="text" name="no_tlp" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Alamat Lengkap</label>
              <textarea name="alamat" class="form-control" rows="3" required></textarea>
            </div>
            <div class="form-group">
              <label>Provinsi</label>
              <input type="text" name="provinsi" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Kota/Kabupaten</label>
              <input type="text" name="kota" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Kecamatan</label>
              <input type="text" name="kecamatan" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Kelurahan</label>
              <input type="text" name="kelurahan" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Kode Pos</label>
              <input type="text" name="kodepos" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">
              <i class="fa fa-save"></i> Simpan Alamat
            </button>
          </form>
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
