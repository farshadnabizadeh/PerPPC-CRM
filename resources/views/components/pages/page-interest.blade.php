@extends('master')
@section('title','dashboard')
@section('body')
<main id="main" class="main">

    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                      <h5 class="card-title">Lead Source</h5>

                      <!-- Table with stripped rows -->
                      <table class="table table-striped">
                        <thead>
                          <tr>
                            <th scope="col">id</th>
                            <th scope="col">Lead Interest</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $item)
                        <tr>
                            <td>{{ $item['id'] }}</td>
                            <td>{{ ($item['Treatments'])[0] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <!-- End Table with stripped rows -->

            </div>
        </div>
    </div>
</div>
</div>
</main>

@endsection
@section('scripts')
<script type="module" src="{{ asset('js/scripts/company.js') }}"></script>
@endsection