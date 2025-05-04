
<form id="formCurso" method="POST" action="{{ route('admin.menu.user.student.update', ['id' => $student->id]) }}">
    @csrf
    @include('components.usuario.aluno.modal_aluno')
</form>
