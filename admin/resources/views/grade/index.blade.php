@extends('layouts.app')
@section('title', 'Kelas')
@section('blockhead')
    <link rel="stylesheet" href="{{ asset('porto/vendor/datatables/media/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatable.css') }}">
@endsection
@section('content')
    @include('grade.partials.page-header')

    <div class="row justify-content-center">
        @include('grade.partials.grade')
        @include('grade.partials.subgrade')
    </div>

    @include('grade.edit-grade')
    @include('include.modal-delete')
@endsection
@section('blockfoot')
    <script src="{{ asset('porto/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('porto/vendor/datatables/media/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/js/default-datatable2.js') }}"></script>
    <script src="{{ asset('assets/js/default-ajax2.js') }}"></script>
    <script src="{{ asset('assets/js/grade/delete.js') }}"></script>
    <script src="{{ asset('assets/js/grade/edit-data.js') }}"></script>
    <script src="{{ asset('assets/js/input-number-strict.js') }}"></script>
    <script>
        const deleteSuccess = "{{ session()->has('delete') }}";
        const deleteMessage = "{{ Lang::get('admin.delete-success') }}";

        // Menampilkan pnotify setelah berhasil menghapus tahun ajaran
        if (deleteSuccess) {
            new PNotify({
                title: "Berhasil!",
                text: deleteMessage,
                addclass: "icon-nb",
                width: "340px",
                icon: false,
                type: "success",
                addclass: 'notification-success',
            });
        }

        let urlGrade = "{{ route('grade.list') }}";
        let orderFalseGrade = [4];
        let selectorGrade = ".grade"
        var gradeDatatable = "";

        $(function() {
            gradeDatatable = initCustomDatatables(urlGrade, orderFalseGrade, selectorGrade);
        });

        let urlSubGrade = "{{ route('sub-grade.list') }}";
        let orderFalseSubGrade = [3];
        let selectorSubGrade = ".sub-grade"
        var subGradeDatatable = "";

        $(function() {
            subGradeDatatable = initCustomDatatables(urlSubGrade, orderFalseSubGrade, selectorSubGrade);
        });
    </script>
    <script>
        $('.tbr_master, .tbr_master__academic').addClass('nav-expanded');
        $('.tbr_master__grade').addClass('nav-active');
    </script>
@endsection