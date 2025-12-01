use banco_dois;

/*CRIANDO A TABELA */
create table vendedor
	( codigo_vendedor int not null,	
	nome_vendedor varchar(40),
    salario_decimal varchar(10)
    );

/*INSERINDO DADOS*/
	insert into vendedor(codigo_vendedor, nome_vendedor, salario_decimal) 
	values ( "1", 'Elinton Rodrigues de Mira', 'R$1550,00');

	insert into vendedor(codigo_vendedor, nome_vendedor, salario_decimal) 
	values ( "2", 'Adenaldo Gonçalves', 'R$170,90');
    
	insert into vendedor(codigo_vendedor, nome_vendedor, salario_decimal) 
	values ( "3", 'Wlington Gonçalves', 'R$1907,90');
    
	insert into vendedor(codigo_vendedor, nome_vendedor, salario_decimal) 
	values ( "4", 'Isaac Nilson', 'R$1890,50');
    
	insert into vendedor(codigo_vendedor, nome_vendedor, salario_decimal) 
	values ( "5", 'Mary Shelly', 'R$2780,90');
    
	insert into vendedor(codigo_vendedor, nome_vendedor, salario_decimal) 
	values ( "6", 'Edgar Alan Poe', 'R$1900,70');
	
	insert into vendedor(codigo_vendedor, nome_vendedor, salario_decimal) 
	values ( "7", 'Diogo Defante', 'R$1705,90');	
    
	insert into vendedor(codigo_vendedor, nome_vendedor, salario_decimal) 
	values ( "8", 'Jhon Kennedy', 'R$1585,50');	
    
	insert into vendedor(codigo_vendedor, nome_vendedor, salario_decimal) 
	values ( "9", 'Pitolomeu Destsal', 'R$2330,45');	
    
	insert into vendedor(codigo_vendedor, nome_vendedor, salario_decimal) 
	values ( "10", 'William Shecksper', 'R$3400,90');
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

-- USANDO PROCEDURE

call add_cadastro('11', 'Devon Alves', 'R$ 1700,56');
