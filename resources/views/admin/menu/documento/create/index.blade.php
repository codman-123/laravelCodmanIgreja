
{{ $doc = null }}

<form id="formCurso" method="POST" action="{{ route('admin.menu.docs.store') }}" enctype="multipart/form-data">
    @csrf
    @include('components.documento.modal_documento')
</form>
