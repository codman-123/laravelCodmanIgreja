@if (session("submodulo.store"))
<script>
   Swal.fire({
      icon: 'success',
      title: 'Submódulo Criado Com Sucesso !',
      timer: 1500,
      showConfirmButton: false
   });
</script>
@endif

@if ($errors->any())
   <script>
       Swal.fire({
           icon: 'error',
           title: 'Erro',
           text: 'Verifique os Dados e Tente Novamente'
       });
   </script>
@endif

@if (session("submodulo.update"))
   <script>
       Swal.fire({
          icon: 'success',
          title: 'Submódulo Editado Com Sucesso!',
          timer: 1500,
          showConfirmButton: false
       });
   </script>
@endif
@if (session("submodulo.destroy"))
   <script>
       Swal.fire({
          icon: 'success',
          title: 'Submódulo Eliminado Com Sucesso!',
          timer: 1500,
          showConfirmButton: false
       });
   </script>
@endif 