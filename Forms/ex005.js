function ValorPago() {
    let ValorNecessario = Number(document.querySelector('div#ValorFim').textContent);
    let ValorPago = Number(document.querySelector('input#ValorPago').value);
    let div = document.querySelector('div#Resultado');

    if (ValorPago >= ValorNecessario) {
        let troco = (ValorPago - ValorNecessario).toFixed(2);
        div.innerHTML = `<p>Valor Pago com sucesso!</p>`;
        div.innerHTML += `<p>Você pagou <em>R$ ${ValorPago.toFixed(2)}</em> e recebeu de troco <strong>$ ${troco}</strong></p>`;
    } else {
        div.innerHTML = `<p>Você não tinha dinheiro suficiente!</p>`;
        div.innerHTML += `<p>Você tinha $ ${ValorPago.toFixed(2)} e deveria ter $ ${ValorNecessario.toFixed(2)}</p>`;
    }
}
