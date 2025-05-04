
{{ $registration = null }}

<form id="formCurso" method="POST" action="{{ route('admin.menu.academic.registration.store') }}">
    @csrf
    @include('components.academico.matricula.modal_matricula')
</form>

