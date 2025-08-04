```php
     <!DOCTYPE html>
     <html>
     <head>
         <meta charset="UTF-8">
         <title>Relatório de Solicitação</title>
         <style>
             body { font-family: Arial, sans-serif; }
             .header { text-align: center; margin-bottom: 20px; }
             .content { margin: 20px; }
             .content p { margin: 5px 0; }
         </style>
     </head>
     <body>
         <div class="header">
             <h1>Relatório de Solicitação #{{ $solicitacaoId }}</h1>
             <p>Data: {{ $dataAtual }}</p>
         </div>
         <div class="content">
             <p><strong>Título:</strong> {{ $titulo }}</p>
             <p><strong>Descrição:</strong> {{ $descricao }}</p>
             <p><strong>Departamento:</strong> {{ $departamento }}</p>
             <p><strong>Sede:</strong> {{ $sede }}</p>
             <p><strong>Emissor:</strong> {{ $emissor }}</p>
             <p><strong>Destinatário:</strong> {{ $destinatario }}</p>
             <p><strong>Status:</strong> {{ $status }}</p>
             <p><strong>Data de Criação:</strong> {{ $dataCriacao }}</p>
             <p><strong>Data de Aprovação:</strong> {{ $dataAprovacao }}</p>
         </div>
     </body>
     </html>
     ```
