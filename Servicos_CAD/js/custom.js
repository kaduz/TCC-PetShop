$(function() {
 
    // Atribui evento e função para limpeza dos campos
    $('#nome').on('input', limpaCampos);
 
    // Dispara o Autocomplete a partir do segundo caracter
    $( "#nome" ).autocomplete({
	    minLength: 2,
	    source: function( request, response ) {
	        $.ajax({
	            url: "proc_pesq_user.php",
	            dataType: "json",
	            data: {
	            	acao: 'autocomplete',
	                parametro: $('#nome').val()
	            },
	            success: function(data) {
	               response(data);
	            }
	        });
	    },
	    focus: function( event, ui ) {
	        $("#nome").val( ui.item.nome );
	        carregarDados();
	        return false;
	    },
	    select: function( event, ui ) {
	        $("#nome").val( ui.item.nome );
	        return false;
	    }
    })
    .autocomplete( "instance" )._renderItem = function( ul, item ) {
      return $( "<li>" )
        .append( "<a><b>CPF: </b>" + item.cpf + "<br><b>Telefone: </b>" + item.telefone +"<br><b>Nome: </b>" + item.nome + "</a><br>" )
        .appendTo( ul );
    };
 
    // Função para carregar os dados da consulta nos respectivos campos
    function carregarDados(){
    	var busca = $('#nome').val();
 
    	if(busca != "" && busca.length >= 2){
    		$.ajax({
	            url: "proc_pesq_user.php",
	            dataType: "json",	
	            data: {
	            	acao: 'consulta',
	                parametro: $('#nome').val()
	            },
	            success: function( data ) {
	               $('#cpf').val(data[].cpf);
	               $('#telefone').val(data[].telefone);
	               $('#nome').val(data[].nome);
	               /*$('#valor_compra').val(data[].valor_compra);
	               $('#valor_venda').val(data[].valor_venda);
	               $('#data_cadastro').val(data[].data_cadastro);
	               $('#status').val(data[].status);*/
	            }
	        });
    	}
    }
 
    // Função para limpar os campos caso a busca esteja vazia
    function limpaCampos(){
       var busca = $('#nome').val();
 
       if(busca == ""){
	   $('#cpf').val('');
           $('#telefone').val('')
           $('#nome').val('');
           /*$('#valor_compra').val('');
           $('#valor_venda').val('');
           $('#data_cadastro').val('');
           $('#status').val('')*/
       }
    }
});