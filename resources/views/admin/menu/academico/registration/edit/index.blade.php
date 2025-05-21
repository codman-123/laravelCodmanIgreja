<form id="formCurso" method="POST"
    action="{{ route('admin.menu.academic.registration.update', ['id' => $registration->id]) }}">
    @csrf
    @include('components.academico.matricula.modal_matricula')
</form>
