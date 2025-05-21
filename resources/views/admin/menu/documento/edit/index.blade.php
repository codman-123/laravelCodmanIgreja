<form id="" method="POST" action="{{ route('admin.menu.docs.update', ['id' => $doc->id]) }}"
    enctype="multipart/form-data">
    @csrf
    @include('components.documento.modal_documento')
</form>
