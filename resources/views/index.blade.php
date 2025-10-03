@extends('interface.layouts.main')
@section('main-panel-yield')
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin">
                <div class="d-flex justify-content-between flex-wrap">
                    <div class="d-flex align-items-end flex-wrap">
                        <div class="mr-md-3 mr-xl-5">
                            <h2>Selamat Datang Di Dashboard</h2>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-end flex-wrap">
                        {{-- <button type="button"
                        class="btn btn-light bg-white btn-icon mr-3 d-none d-md-block ">
                        <i class="mdi mdi-download text-muted"></i>
                    </button>
                    <button type="button" class="btn btn-light bg-white btn-icon mr-3 mt-2 mt-xl-0">
                        <i class="mdi mdi-clock-outline text-muted"></i>
                    </button>
                    <button type="button" class="btn btn-light bg-white btn-icon mr-3 mt-2 mt-xl-0">
                        <i class="mdi mdi-plus text-muted"></i>
                    </button> --}}
                        {{-- <a href="/cetak_index"><button class="btn btn-primary mt-2 mt-xl-0">Download report</button></a> --}}
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body dashboard-tabs p-0">
                        <p>
                            <br>
                        </p>
                        <ul class="nav nav-tabs px-8" role="tablist">

                        </ul>
                        <div class="tab-content py-0 px-0">
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        <div class="row">
            <div class="col-md-12 stretch-card">
                <div class="card">
                    <div class="card-body">
                        <p class="card-title">Laporan Keseluruhan</p>
                        <div class="table-responsive">
                            <table id="recent-purchases-listing" class="table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Name</th>
                                        <th>Jumlah Produksi</th>
                                        <th>Jenis Barang</th>
                                        <th>Tanggal Produksi</th>
                                        <th>Outlet</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Adi</td>
                                        <td>22 Barang</td>
                                        <td>Furnitur Ruang Tamu</td>
                                        <td>06 Jan 2022</td>
                                        <td>Singosari</td>
                                     
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Julia</td>
                                        <td>12 Barang</td>
                                        <td>Furnitur Ruang Keluarga</td>
                                        <td>18 Jul 2022</td>
                                        <td>Malang</td>
                                        
                                        
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Yuniar Faizati</td>
                                        <td>19 Barang</td>
                                        <td>Furnitur Ruang Makan</td>
                                        <td>16 Jul 2022</td>
                                        <td>Bali</td>
                                        
                                       
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td>Saputra</td>
                                        <td>16 Barang</td>
                                        <td>Furnitur Ruang Tamu</td>
                                        <td>30 Apr 2022</td>
                                        <td>Sidoarjo</td>
                                        
                                    </tr>                                                                
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
