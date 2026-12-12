<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\{Controller,Auth,Database};
final class DashboardController extends Controller
{
    public function home(): void { $this->redirect(Auth::check() ? '/admin' : '/login'); }
    public function index(): void
    {
        $db = Database::connection();
        $stats = ['users_total'=>0,'users_active'=>0,'users_inactive'=>0,'roles_total'=>0];
        if (Auth::can('users.consultar')) {
            $row = $db->query("SELECT COUNT(*) total, SUM(status='active') active, SUM(status='inactive') inactive FROM users")->fetch();
            $stats['users_total']=(int)$row['total']; $stats['users_active']=(int)$row['active']; $stats['users_inactive']=(int)$row['inactive'];
        }
        if (Auth::can('roles.consultar')) $stats['roles_total']=(int)$db->query('SELECT COUNT(*) FROM roles')->fetchColumn();
        $this->view('dashboard/index',['title'=>'Painel','breadcrumbs'=>['Dashboard'=>null],'roles'=>Auth::roles(),'stats'=>$stats]);
    }
}
