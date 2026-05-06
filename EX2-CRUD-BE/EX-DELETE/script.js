// 1. Capturamos os elementos da tela
const inputId = document.getElementById('unicornId');
const btnDelete = document.getElementById('btnDelete');
const divResultado = document.getElementById('resultado');

// 2. Definimos a função que fará a deleção
async function deletarUnicornio() {
    const id = inputId.value.trim();
    const apiBase = "https://jsonplaceholder.typicode.com/posts/";

    if (!id) {
        alert("ID obrigatório!");
        return;
    }

    try {
        // Equivale ao stream_context_create + file_get_contents do PHP
        const response = await fetch(apiBase + id, {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json' }
        });

        if (response.ok) {
            divResultado.innerHTML = `<p style="color: green">Sucesso! Unicórnio removido.</p>`;
        } else {
            divResultado.innerHTML = `<p style="color: red">Erro: Registro não encontrado.</p>`;
        }

    } catch (erro) {
        divResultado.innerHTML = `<p>Erro de conexão.</p>`;
    }
}


btnDelete.addEventListener('click', deletarUnicornio);