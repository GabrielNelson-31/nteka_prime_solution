<?php
declare(strict_types=1); namespace App\Controllers; use App\Core\{Controller,Database}; final class PermissionController extends Controller {public function index():void{$items=Database::connection()->query('SELECT * FROM permissions ORDER BY module,operation')->fetchAll();$this->view('permissions/index',['title'=>'Permissões','breadcrumbs'=>['Permissões'=>null],'permissions'=>$items]);}}
