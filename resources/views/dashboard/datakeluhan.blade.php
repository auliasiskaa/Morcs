@extends('layouts.app')

@section('content')

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Data Keluhan</h5>
              
              <!-- Table with stripped rows -->
              <table class="table datatable table-hover table-striped">
                <thead>
                  <tr>
                    <th>
                      <b>#</b>
                    </th>
                    <th>Proyek</th>
                    <th data-type="date" data-format="YYYY/DD/MM">Tanggal Mulai</th>
                    <th data-type="date" data-format="YYYY/DD/MM">Tanggal Selesai</th>
                    <th>Deskripsi</th>
                    <th>Pelacak</th>  
                    <th>Aksi</th>                   
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>001</td>
                    <td>PKU-Sruweng</td>
                    <td>01/10/2025</td>
                    <td>02/10/2025</td>
                    <td>Bug #25254: Akses penerimaan resep loading lama</td>
                    <td>Revisi</td>
                    <td> <a href="#" class="btn btn-primary btn-sm"><i class="bi bi-eye"></i> Detail</a></td>

                </tr>
                  <tr>
                    <td>002</td>
                    <td>PKU-Sruweng</td>
                    <td>01/10/2025</td>
                    <td>02/10/2025</td>
                    <td>Bug #25254: Akses penerimaan resep loading lama</td>
                    <td>Bug</td>
                    <td> <a href="#" class="btn btn-primary btn-sm"><i class="bi bi-eye"></i> Detail</a></td>
                  </tr>
                  <tr>
                    <td>003</td>
                    <td>PKU-Sruweng</td>
                    <td>01/10/2025</td>
                    <td>02/10/2025</td>
                    <td>Bug #25254: Akses penerimaan resep loading lama</td>
                    <td>Revisi</td>
                    <td> <a href="#" class="btn btn-primary btn-sm"><i class="bi bi-eye"></i> Detail</a></td>
                  </tr>
                  <tr>
                    <td>004</td>
                    <td>PKU-Sruweng</td>
                    <td>01/10/2025</td>
                    <td>02/10/2025</td>
                    <td>Bug #25254: Akses penerimaan resep loading lama</td>
                    <td>Revisi</td>
                    <td> <a href="#" class="btn btn-primary btn-sm"><i class="bi bi-eye"></i> Detail</a></td>
                  </tr>
                  <tr>
                    <td>005</td>
                    <td>PKU-Sruweng</td>
                    <td>01/10/2025</td>
                    <td>02/10/2025</td>
                    <td>Bug #25254: Akses penerimaan resep loading lama</td>
                    <td>Revisi</td>
                    <td> <a href="#" class="btn btn-primary btn-sm"><i class="bi bi-eye"></i> Detail</a></td>
                  </tr>
                  <tr>
                    <td>006</td>
                    <td>PKU-Sruweng</td>
                    <td>01/10/2025</td>
                    <td>02/10/2025</td>
                    <td>Bug #25254: Akses penerimaan resep loading lama</td>
                    <td>Bug</td>
                    <td> <a href="#" class="btn btn-primary btn-sm"><i class="bi bi-eye"></i> Detail</a></td>
                  </tr>
                  <tr>
                    <td>007</td>
                    <td>PKU-Sruweng</td>
                    <td>01/10/2025</td>
                    <td>02/10/2025</td>
                    <td>Bug #25254: Akses penerimaan resep loading lama</td>
                    <td>Revisi</td>
                    <td> <a href="#" class="btn btn-primary btn-sm"><i class="bi bi-eye"></i> Detail</a></td>
                  </tr>
                  <tr>
                    <td>008</td>
                    <td>PKU-Sruweng</td>
                    <td>01/10/2025</td>
                    <td>02/10/2025</td>
                    <td>Bug #25254: Akses penerimaan resep loading lama</td>
                    <td>Revisi</td>
                    <td> <a href="#" class="btn btn-primary btn-sm"><i class="bi bi-eye"></i> Detail</a></td>
                  </tr>
                  <tr>
                    <td>009</td>
                    <td>PKU-Sruweng</td>
                    <td>01/10/2025</td>
                    <td>02/10/2025</td>
                    <td>Bug #25254: Akses penerimaan resep loading lama</td>
                    <td>Bug</td>
                    <td> <a href="#" class="btn btn-primary btn-sm"><i class="bi bi-eye"></i> Detail</a></td>
                  </tr>
                  <tr>
                    <td>0010</td>
                    <td>RS-Bontang</td>
                    <td>01/10/2025</td>
                    <td>02/10/2025</td>
                    <td>Bug #25254: Akses penerimaan resep loading lama</td>
                    <td>Revisi</td>
                    <td> <a href="#" class="btn btn-primary btn-sm"><i class="bi bi-eye"></i> Detail</a></td>
                  </tr>
                </tbody>
              </table>
              <!-- End Table with stripped rows -->

            </div>
          </div>

        </div>
      </div>
    </section>
  @endsection