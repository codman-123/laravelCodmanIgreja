
{{ $student = null }}

<form id="formCurso" method="POST" action="{{ route('admin.menu.user.student.store') }}">
    @csrf
    @include('components.usuario.aluno.modal_aluno')
</form>
