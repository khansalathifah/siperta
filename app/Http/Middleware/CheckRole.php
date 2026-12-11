<?php
namespace App\Http\Middleware;
use Closure; use Illuminate\Http\Request; use Illuminate\Support\Facades\Auth;
class CheckRole {
 public function handle(Request $request, Closure $next, string $role) {
  if (!Auth::check()) return redirect()->route('login');
  $actual = session('role');
  if (!$actual) { $email=strtolower(Auth::user()->email); $actual=str_starts_with(substr(strrchr($email,'@') ?: '',1),'student')?'mahasiswa':(str_starts_with(substr(strrchr($email,'@') ?: '',1),'dosen')?'dosen':(str_starts_with(substr(strrchr($email,'@') ?: '',1),'admin')?'admin':null)); }
  abort_unless($actual === $role, 403, 'Anda tidak memiliki hak akses ke halaman ini.');
  return $next($request);
 }
}
