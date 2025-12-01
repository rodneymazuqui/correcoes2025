use bdsalario

/*CRIANDO A TABELA */
create table vendedor
	( codigo_vendedor int not null,	
	nome_vendedor varchar(40),
    salario_decimal varchar(10)
    );

/*INSERINDO DADOS*/
	insert into vendedor(codigo_vendedor, nome_vendedor, salario_decimal) 
	values ( "1", 'Maria Braga', 'R$1550,00');

	insert into vendedor(codigo_vendedor, nome_vendedor, salario_decimal) 
	values ( "2", 'Silvio Santos', 'R$170,90');
    
	insert into vendedor(codigo_vendedor, nome_vendedor, salario_decimal) 
	values ( "3", 'Rodrigo Alencar', 'R$1997,99');
    
	insert into vendedor(codigo_vendedor, nome_vendedor, salario_decimal) 
	values ( "4", 'Tobey Magry',R$6570,71');
    
	insert into vendedor(codigo_vendedor, nome_vendedor, salario_decimal) 
	values ( "5", 'Tiberio Reis', 'R$2670,90');
    
	insert into vendedor(codigo_vendedor, nome_vendedor, salario_decimal) 
	values ( "6", 'Ana Catarina','R$4370,770');
	
	insert into vendedor(codigo_vendedor, nome_vendedor, salario_decimal) 
	values ( "7", 'Mirabela Costa','R$1705,65');	
    
	insert into vendedor(codigo_vendedor, nome_vendedor, salario_decimal) 
	values ( "8", 'Jack Rose', 'R$1185,65');	
    
	insert into vendedor(codigo_vendedor, nome_vendedor, salario_decimal) 
	values ( "9", 'Michael Jackson', 'R$3760,45');	
    
	insert into vendedor(codigo_vendedor, nome_vendedor, salario_decimal) 
	values ( "10", 'Tiago Milton', 'R$2799,70');
    select * from vendedor;
    
select * from vendedor;

-- PROCEDURE que insere um novo cadastro(codigo, nome e salario) 
DELIMITER $$
create procedure add_cadastro(c varchar(100), n varchar(100), s varchar(100))
begin
	insert into vendedor(codigo_vendedor, nome_vendedor, salario_decimal)
	values (c, n, s);
	select * from vendedor;
end $$

DELIMITER $$; 

-- ADCIONANDO COM PROCEDURE

call add_cadastro('11', 'Devon Alves', 'R$ 1700,56');
