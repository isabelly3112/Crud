document.getElementById('btnDelete').addEventListener('click', async () => {
    const id = document.getElementById('unicornId').value;
    
    // Enviamos para o NOSSO servidor (index.php)
    const response = await fetch('../index.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: id })
    });

    const dados = await response.json();
    document.getElementById('resultado').innerText = dados.mensagem;
});