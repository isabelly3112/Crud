document.getElementById('btnAtualizar').addEventListener('click', async () => {
    const msgDiv = document.getElementById('mensagem');
    
    // 1. Coletar dados do formulário
    const dados = {
        id: document.getElementById('unicorn_id').value,
        name: document.getElementById('nome').value,
        age: parseInt(document.getElementById('idade').value),
        colour: document.getElementById('cor').value
    };

    // Validação simples
    if (!dados.id) {
        msgDiv.innerText = "Por favor, insira o ID do unicórnio.";
        return;
    }

    msgDiv.innerText = "Atualizando...";

    try {
        // 2. Enviar para o Back-End (PHP)
        const resposta = await fetch('API-update.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(dados)
        });

        const resultado = await resposta.json();

        // 3. Exibir o resultado para o usuário
        if (resultado.erro) {
            msgDiv.style.color = "red";
            msgDiv.innerText = "Erro: " + resultado.mensagem;
        } else {
            msgDiv.style.color = "green";
            msgDiv.innerText = resultado.mensagem;
        }

    } catch (error) {
        msgDiv.style.color = "red";
        msgDiv.innerText = "Erro de conexão com o servidor.";
    }
});