<a class="dropdown-item" href="#" onclick="confirmarExclusao({{ $avaliacao->id }}, '{{ $avaliacao->aluno->name ?? 'Avaliação' }}')">
    <i class="fas fa-trash-alt me-2 text-danger"></i> Excluir
</a>

<script>
function confirmarExclusao(id, nome) {
    Swal.fire({
        title: 'Confirmar Exclusão',
        text: `Tem certeza que deseja excluir a avaliação do aluno "${nome}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sim, excluir!',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Criar um formulário temporário para enviar a requisição DELETE
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/menu/avaliacoes/${id}`;

            // Adicionar o token CSRF
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            form.appendChild(csrfToken);

            // Adicionar o método DELETE
            const methodField = document.createElement('input');
            methodField.type = 'hidden';
            methodField.name = '_method';
            methodField.value = 'DELETE';
            form.appendChild(methodField);

            // Adicionar o formulário ao DOM e enviar
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>
