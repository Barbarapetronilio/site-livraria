// script.js
document.addEventListener('DOMContentLoaded', function() {
    
    const form = document.getElementById('form-cadastro');
    
    if (form) {
        form.addEventListener('submit', function(event) {
            
            const nomeInput = document.getElementById('nome_produto');
            const autorInput = document.getElementById('autor_produto'); // NOVO CAMPO
            const precoInput = document.getElementById('preco');
            const categoriaSelect = document.getElementById('categoria_id');
            
            let isValid = true; 

            // 1. Título do Livro (obrigatório)
            if (nomeInput.value.trim() === "") {
                alert('O Título do Livro é obrigatório.');
                nomeInput.focus();
                isValid = false;
            }

            // 2. Autor(a) (obrigatório)
            if (isValid && autorInput.value.trim() === "") {
                alert('O nome do(a) Autor(a) é obrigatório.');
                autorInput.focus();
                isValid = false;
            }

            // 3. Preço (numérico e positivo)
            const preco = parseFloat(precoInput.value);
            if (isValid && (isNaN(preco) || preco <= 0)) {
                alert('O Preço deve ser um valor numérico positivo.');
                precoInput.focus();
                isValid = false;
            }

            // 4. Gênero/Categoria (selecionado)
            if (isValid && categoriaSelect.value === "") {
                alert('Por favor, selecione um Gênero/Categoria.');
                categoriaSelect.focus();
                isValid = false;
            }

            // Se a validação falhar, impede o envio do formulário
            if (!isValid) {
                event.preventDefault(); 
            }
        });
    }
});