$(document).ready(function () {

    let configuracoesValidacao = {
        'input[name="nome"]': ['validarNome', 'nomeErro'],
        'input[name="apelido"]': ['validarNome', 'apelidoErro'],
        'input[name="nomeFornecedor"]': ['validarNome', 'nomeFornecedorErro'],
        'input[name="nomeUtilizador"]': ['validarNome', 'nomeUtilizadorErro'],
        'input[name="produto"]': ['validarNome', 'produtoErro'],
        'input[name="apelidoUtilizador"]': ['validarNome', 'apelidoUtilizadorErro'],
        'input[name="nomeCliente"]': ['validarNome', 'nomeClienteErro'],
        'input[name="apelidoCliente"]': ['validarNome', 'apelidoClienteErro'],
        'input[name="nome_cliente"]': ['validarNome', 'nome_clienteErro'],
        'input[name="apelido_cliente"]': ['validarNome', 'apelido_clienteErro'],
        'input[name="nomePerfil"]': ['validarNome', 'nomePerfilErro'],
        'input[name="nomeCaixa"]': ['validarNome', 'nomeCaixaErro'],
        'input[name="atualizarCaixa"]': ['validarNome', 'atualizarCaixaErro'],
        'input[name="nomeBairro"]': ['validarNome', 'nomeBairroErro'],
        'input[name="atualizarBairro"]': ['validarNome', 'atualizarBairroErro'],
        'input[name="nomeContinente"]': ['validarNome', 'nomeContinenteErro'],
        'input[name="atualizarContinente"]': ['validarNome', 'atualizarContinenteErro'],
        'input[name="nomeDistrito"]': ['validarNome', 'nomeDistritoErro'],
        'input[name="atualizarDistrito"]': ['validarNome', 'atualizarDistritoErro'],
        'input[name="nomeLocalidade"]': ['validarNome', 'nomeLocalidadeErro'],
        'input[name="atualizarLocalidade"]': ['validarNome', 'atualizarLocalidadeErro'],
        'input[name="nomePais"]': ['validarNome', 'nomePaisErro'],
        'input[name="atualizarPais"]': ['validarNome', 'atualizarPaisErro'],
        'input[name="nomePostoAdministrativo"]': ['validarNome', 'nomePostoAdministrativoErro'],
        'input[name="nomeProvincia"]': ['validarNome', 'nomeProvinciaErro'],
        'input[name="nome_provincia"]': ['validarNome', 'nome_provinciaErro'],

        'input[name="quantidade"]': ['validarNumeroInteiro', 'quantidadeErro'],
        'input[name="stock"]': ['validarNumeroInteiro', 'stockErro'],
        'input[name="nrEmpresa"]': ['validarNumeroInteiro', 'nrEmpresaErro'],
        'input[name="bi"]': ['validarNumeroInteiro', 'biErro'],

        'input[name="precoUnitario"]': ['validarPreco', 'precoUnitarioErro'],
        'input[name="preco"]': ['validarPreco', 'precoErro'],

        'input[name="dataValidade"]': ['validarDataValidade', 'dataValidadeErro'],
        'input[name="dataConfeccao"]': ['validarDatasProduto', 'dataConfeccaoErro'],
        'input[name="dataCompra"]': ['validarDataValidade', 'dataCompraErro'],

        'input[name="senha"]': ['validarPalavraPasse', 'senhaErro'],
        'input[name="novaSenha"]': ['validarPalavraPasse', 'novaSenhaErro'],
        'input[name="confirmarSenha"]': ['validarPalavraPasse', 'confirmarSenhaErro'],
        'input[name="nova_senha"]': ['validarPalavraPasse', 'nova_senhaErro'],
        'input[name="confirma_senha"]': ['validarPalavraPasse', 'confirma_senhaErro'],

        'input[name="contacto"]': ['validarContacto', 'contactoErro'],

        'input[name="email"]': ['validarEmail', 'emailErro'],
    };

    // Função para criar elemento de erro se não existir
    function criarElementoErro(id) {
        if ($('#' + id).length === 0) {
            $('<span/>', {
                'id': id,
                'class': 'erro-mensagem',
                'style': 'color: #c62828; font-size: 0.85em; display: block; margin-top: 2px;'
            }).appendTo('.campo:last'); // Adiciona após o campo pai
        }
    }

    // Obtém (ou cria) o span de erro associado a um campo.
    // Usa o span com o id configurado quando existir no mesmo formulário;
    // caso contrário cria um span logo a seguir ao campo.
    function obterSpanErro(campo) {
        let configuracao = configuracoesValidacao['input[name="' + campo.attr('name') + '"]'];
        let $span = $();
        if (configuracao) {
            $span = campo.closest('form').find('[id="' + configuracao[1] + '"]');
        }
        if ($span.length === 0) {
            $span = campo.next('.erro-mensagem');
        }
        if ($span.length === 0) {
            $span = $('<span/>', {
                'class': 'erro-mensagem',
                'style': 'color: #c62828; font-size: 0.85em; display: block; margin-top: 2px;'
            }).insertAfter(campo);
        }
        return $span;
    }

    // Função para limpar erro de um campo
    function limparErro(campo) {
        obterSpanErro(campo).text('').hide();
        campo.removeClass('campo-erro');
    }

    // Função para mostrar erro em um campo
    function mostrarErro(campo, mensagem) {
        obterSpanErro(campo).text(mensagem).show();
        campo.addClass('campo-erro');
    }

    window.validarNome = function (campo, valor) {
        if (valor === undefined || valor === null) {
            return '';
        }
        // Verificar se contém apenas espaços antes de remover o espaço em branco
        if (/^\s+$/.test(valor)) {
            return 'Por favor, insira um nome válido';
        }
        valor = $.trim(valor);

        // Verificar se contém números
        if (/[0-9]/.test(valor)) {
            return 'O nome não deve conter números.';
        }

        // Verificar caracteres especiais (apenas letras, espaços e acentos permitidos)
        if (!/^[a-zA-ZÀ-ÿ\s]+$/.test(valor)) {
            return 'O nome deve conter apenas letras e espaços.';
        }

        return '';
    };

    window.validarNumeroInteiro = function (campo, valor) {
        if (valor === undefined || valor === null) {
            return '';
        }
        valor = $.trim(valor);

        if (!/^[1-9]\d*$/.test(valor)) {
            return 'Por favor, insira um número inteiro positivo';
        }

        return '';
    };

    window.validarPreco = function (campo, valor) {
        if (valor === undefined || valor === null) {
            return '';
        }
        valor = $.trim(valor);

        let padraoPreco = /^\d+(\.\d{1,2})?$/;

        if (!padraoPreco.test(valor)) {
            return 'Por favor, insira um valor de preço válido.';
        }

        // Verificar se é maior que zero
        let numero = parseFloat(valor);
        if (numero <= 0) {
            return 'O preço deve ser superior a zero.';
        }

        return '';
    };


    window.validarDataValidade = function (campo, valor) {
        if (valor === undefined || valor === null) {
            return '';
        }
        valor = $.trim(valor);

        // Verificar se está vazio
        if (valor === '') {
            return '';
        }

        // Formato da data: yyyy-mm-dd
        // let padraoData = /^\d{4}-\d{2}-\d{2}$/;
        // if (!padraoData.test(valor)) {
        //     return 'Por favor, insira uma data de validade ';
        // }

        // Comparar com a data atual (apenas dia/mês/ano, sem horas)
        let hoje = new Date();
        hoje.setHours(0, 0, 0, 0);
        let partesData = valor.split('-');
        let dataValidade = new Date(parseInt(partesData[0], 10), parseInt(partesData[1], 10) - 1, parseInt(partesData[2], 10));

        // Se a data for inválida (inclui datas inexistentes, ex.: 2026-02-31)
        if (isNaN(dataValidade) ||
            dataValidade.getMonth() !== parseInt(partesData[1], 10) - 1 ||
            dataValidade.getDate() !== parseInt(partesData[2], 10)) {
            return 'Data de validade inválida.';
        }

        // Verificar se a data de validade é anterior à data atual
        if (dataValidade < hoje) {
            return 'A data de validade deve ser igual ou posterior à data atual.';
        }

        return '';
    };

    /**
     * validarPalavraPasse: Exige que a palavra-passe tenha, no mínimo, 8 caracteres.
     * @param {string} campo - Nome do campo
     * @param {string} valor - Conteúdo do campo
     * @returns {string} Mensagem de erro ou string vazia se válido
     */
    // window.validarPalavraPasse = function (campo, valor) {
    //     if (valor === undefined || valor === null) {
    //         return '';
    //     }
    //     valor = $.trim(valor);

    //     if (valor === '') {
    //         return '';
    //     }

    //     if (valor.length < 8) {
    //         return 'A palavra-passe deve ter no mínimo 8 caracteres.';
    //     }

    //     return '';
    // };


    window.validarQuantidade = function (campo, valor) {
        if (valor === undefined || valor === null) {
            return '';
        }
        valor = $.trim(valor);

        // Verificar se está vazio
        if (valor === '') {
            return '';
        }

        // Verificar se é número inteiro positivo
        if (!/^[1-9]\d*$/.test(valor)) {
            return 'Por favor, insira uma quantidade válida (número inteiro positivo a partir de 1).';
        }

        return '';
    };


    window.validarStock = function (campo, valor) {
        if (valor === undefined || valor === null) {
            return '';
        }
        valor = $.trim(valor);

        // Verificar se está vazio
        if (valor === '') {
            return '';
        }

        // Verificar se é número inteiro positivo
        if (!/^[1-9]\d*$/.test(valor)) {
            return 'A quantidade de stock deve ser um número inteiro positivo .';
        }

        return '';
    };

    window.validarDatasProduto = function (campo, valor, campoParceiro) {
        if (valor === undefined || valor === null) {
            return '';
        }
        valor = $.trim(valor);

        // Verificar se está vazio
        if (valor === '') {
            return '';
        }

        // // Formato da data: yyyy-mm-dd
        // let padraoData = /^\d{4}-\d{2}-\d{2}$/;
        // if (!padraoData.test(valor)) {
        //     return 'Por favor, insira a data no formato adequado (aaaa-mm-dd).';
        // }

        // Se não houver campo parceiro, não podemos validar
        // if (!campoParceiro) {
        //     return 'Não é possível validar as datas sem o campo correspondente.';
        // }

        // let valorParceiro = $(campoParceiro).val();
        // if (!valorParceiro) {
        //     return '';
        // }

        // // Verificar formato do campo parceiro
        // if (!padraoData.test(valorParceiro)) {
        //     return 'O campo de data correspondente tem um formato inválido.';
        // }

        let valorParceiro = $(campoParceiro).val();
        if (!valorParceiro) {
            return '';
        }

        // Comparar datas
        let data1 = new Date(valor);
        let data2 = new Date(valorParceiro);

        if (isNaN(data1) || isNaN(data2)) {
            return 'Datas são invalidas.';
        }

        // Se o campo for dataConfeccao, verificar que é anterior à dataValidade
        if (campo === 'dataConfeccao') {
            if (data1 >= data2) {
                return 'A data de confeção deve ser anterior à data de validade.';
            }
        }
        // Se o campo for dataValidade, verificar que é posterior à dataConfeccao
        else if (campo === 'dataValidade') {
            if (data1 <= data2) {
                // Isso seria inverso - se dataValidade for conferida contra dataConfeccao
                // O usuário disse: "data de confeção deve ser anterior à data de validade"
                // Então se estamos validando dataValidade, garantimos que dataConfeccao < dataValidade
                // Se dataConfeccao >= dataValidade, é erro
                return 'A data de validade deve ser posterior à data de confeção.';
            }
        }

        return '';
    };

    window.validarContacto = function (campo, valor) {
        if (valor === undefined || valor === null) {
            return '';
        }
        valor = $.trim(valor);
        // Verificar se está vazio
        if (valor === '') {
            return '';
        }

        if (valor.length > 9) {
            return 'O número de contacto ndeve ter apenas 9 caracteres.';
        }

        if (!/^\d+$/.test(valor)) {
            return 'O número de contacto deve conter apenas números.';
        }

        return '';
    };

    window.validarEmail = function (campo, valor) {
        if (valor === undefined || valor === null) {
            return '';
        }
        valor = $.trim(valor);

        // Verificar se está vazio
        if (valor === '') {
            return '';
        }

        // Padrão simples de email
        let padraoEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!padraoEmail.test(valor)) {
            return 'Por favor, insira um endereço de email válido.';
        }

        return '';
    };

    // Eventos de validação nos campos

    // Selector com todos os campos configurados
    let seletorCampos = Object.keys(configuracoesValidacao).join(',');

    // Valida um único campo e mostra/limpa o erro. Devolve true se válido.
    function validarCampo($campo) {
        let nomeCampo = $campo.attr('name');
        let configuracao = configuracoesValidacao['input[name="' + nomeCampo + '"]'];

        if ($campo.prop('readonly')) {
            return true;
        }

        let valor = $campo.val();
        if ($campo.prop('required') && (!valor || $.trim(String(valor)) === '')) {
            mostrarErro($campo, 'Este campo é obrigatório.');
            return false;
        }

        if (!configuracao) {
            return true;
        }

        let metodo = configuracao[0];
        let $form = $campo.closest('form');
        let parceiro;

        // A data de confeção é validada em relação à data de validade do mesmo formulário
        if (nomeCampo === 'dataConfeccao') {
            parceiro = $form.find('input[name="dataValidade"]');
        }

        if (typeof window[metodo] !== 'function') {
            mostrarErro($campo, 'Não foi possível validar este campo.');
            return false;
        }

        let resultado = window[metodo](nomeCampo, valor, parceiro);

        // A data de validade tem também de ser posterior à data de confeção
        if (resultado === '' && nomeCampo === 'dataValidade') {
            let $confeccao = $form.find('input[name="dataConfeccao"]');
            if ($confeccao.length && $confeccao.val() && $.trim(valor) !== '') {
                resultado = window.validarDatasProduto('dataValidade', valor, $confeccao);
            }
        }

        if (resultado !== '') {
            mostrarErro($campo, resultado);
            return false;
        }

        limparErro($campo);
        return true;
    }

    // Aplicar validações quando o utilizador sai de um campo (blur)
    $(document).on('blur', seletorCampos, function () {
        validarCampo($(this));
    });

    // Remover erro enquanto o utilizador está a digitar (keyup)
    $(document).on('keyup', seletorCampos, function () {
        limparErro($(this));
    });

    // Validação de formulário ao submeter

    // Valida todos os campos configurados de um formulário (elemento jQuery)
    function validarCamposDoFormulario($form) {
        let valido = true;
        let $primeiroInvalido = null;

        $form.find(':input').not(':disabled').each(function () {
            if (!validarCampo($(this))) {
                valido = false;
                if (!$primeiroInvalido) {
                    $primeiroInvalido = $(this);
                }
            }
        });

        if ($primeiroInvalido) {
            $primeiroInvalido.focus();
        }

        return valido;
    }

    // Função para validar todos os campos de um formulário
    window.validarFormulario = function (formSeletor) {
        return validarCamposDoFormulario($(formSeletor));
    };

    // Impedir o envio do formulário se algum campo for inválido
    $(document).on('submit', 'form', function (evento) {
        let submitter = evento.originalEvent && evento.originalEvent.submitter;
        if (submitter && submitter.formNoValidate) {
            return;
        }

        if (!validarCamposDoFormulario($(this))) {
            evento.preventDefault();
        }
    });

    // Atalhos para validação entre campos relacionados

    // Validar datas produtos ao mudar a data de confeção
    $(document).on('change', 'input[name="dataConfeccao"]', function () {
        let $form = $(this).closest('form');
        validarCampo($(this));

        let $validade = $form.find('input[name="dataValidade"]');
        if ($validade.length && $validade.val()) {
            validarCampo($validade);
        }
    });

    // Validar datas produtos ao mudar a data de validade
    $(document).on('change', 'input[name="dataValidade"]', function () {
        validarCampo($(this));
    });

});
