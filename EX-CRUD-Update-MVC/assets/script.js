document.getElementById('btn-atualizar').addEventListener('click', async () => {
    const dados = {
        id: document.getElementById('unicorn-id').value,
        name: document.getElementById('name').value,
        age: document.getElementById('age').value,
        colour: document.getElementById('colour').value
    };


    exibirMensagem("Salvando informsções");

    try {
        const conexao = await fetch('../index.php?action=update', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(dados)
        });
        
        const resultado = await conexao.json();

        if (resultado.erro) {
            exibirMensagem("Erro: " + resultado.mensagem);
        } else {
            exibirMensagem("Sucesso: " + resultado.mensagem);
        }
    } catch (error) {
        exibirMensagem("Erro ao comunicar com o servidor.");
    }
});

function exibirMensagem(texto, corFundo) {
    const msgDiv = document.getElementById('mensagem');
    msgDiv.style.display = 'block';
    msgDiv.style.backgroundColor = corFundo;
    msgDiv.innerText = texto;
}