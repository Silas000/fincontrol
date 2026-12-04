<?php

use App\Core\App;

$app = App::obterInstancia();
$router = $app->obterRoteador();

$router->get('/login', 'AuthController@login');
$router->post('/login', 'AuthController@login');
$router->get('/logout', 'AuthController@logout');
$router->get('/alterar-senha', 'AuthController@alterarSenha');
$router->post('/alterar-senha', 'AuthController@alterarSenha');

$router->get('/', 'DashboardController@index');
$router->get('/dashboard', 'DashboardController@index');

$router->get('/contas', 'ContaController@index');
$router->get('/contas/criar', 'ContaController@criar');
$router->post('/contas/criar', 'ContaController@criar');
$router->get('/contas/editar/{id}', 'ContaController@editar');
$router->post('/contas/editar/{id}', 'ContaController@editar');
$router->get('/contas/excluir/{id}', 'ContaController@excluir');

$router->get('/categorias', 'CategoriaController@index');
$router->get('/categorias/criar', 'CategoriaController@criar');
$router->post('/categorias/criar', 'CategoriaController@criar');
$router->get('/categorias/editar/{id}', 'CategoriaController@editar');
$router->post('/categorias/editar/{id}', 'CategoriaController@editar');
$router->get('/categorias/excluir/{id}', 'CategoriaController@excluir');

$router->get('/lancamentos', 'LancamentoController@index');
$router->get('/lancamentos/criar', 'LancamentoController@criar');
$router->post('/lancamentos/criar', 'LancamentoController@criar');
$router->get('/lancamentos/editar/{id}', 'LancamentoController@editar');
$router->post('/lancamentos/editar/{id}', 'LancamentoController@editar');
$router->get('/lancamentos/excluir/{id}', 'LancamentoController@excluir');

$router->get('/metas', 'MetaController@index');
$router->get('/metas/criar', 'MetaController@criar');
$router->post('/metas/criar', 'MetaController@criar');
$router->get('/metas/editar/{id}', 'MetaController@editar');
$router->post('/metas/editar/{id}', 'MetaController@editar');
$router->get('/metas/excluir/{id}', 'MetaController@excluir');
$router->post('/metas/atualizar-progresso/{id}', 'MetaController@atualizarProgresso');

$router->get('/relatorios', 'RelatorioController@index');
$router->get('/relatorios/anual', 'RelatorioController@anual');
$router->get('/relatorios/categoria', 'RelatorioController@categoria');
$router->get('/relatorios/evolucao', 'RelatorioController@evolucao');