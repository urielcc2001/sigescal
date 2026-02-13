<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class IttuxUserSeeder extends Seeder
{
    public function run(): void
    {
        // Recuperamos los roles creados en RoleSeeder
        $roleAdmin = Role::where('name', 'Super Admin')->first();
        $roleJefe = Role::where('name', 'Jefe de departamento')->first();
        $roleCalidad = Role::where('name', 'coordinación de calidad')->first();

        $usuarios = [
            ['name' => 'ADMINISTRADOR', 'email' => 'superadmin@sigescal.com', 'pass' => 'admin123', 'role' => 'Super Admin'],
            ['name' => 'CENTRO DE COMPUTO', 'email' => 'ccomputo@tuxtepec.tecnm.mx', 'pass' => 'ccomputo', 'role' => 'Jefe de departamento'],
            ['name' => 'DIRECTOR', 'email' => 'd@tuxtepec.tecnm.mx', 'pass' => 'direccion', 'role' => 'Jefe de departamento'],
            ['name' => 'CENTRO DE INFORMACION', 'email' => 'cinforma@tuxtepec.tecnm.mx', 'pass' => 'cinforma', 'role' => 'Jefe de departamento'],
            ['name' => 'EXTRAESCOLARES', 'email' => 'deportes@tuxtepec.tecnm.mx', 'pass' => 'deportes', 'role' => 'Jefe de departamento'],
            ['name' => 'CIENCIAS DE LA TIERRA', 'email' => 'ctierra@tuxtepec.tecnm.mx', 'pass' => 'cienciastierra', 'role' => 'Jefe de departamento'],
            ['name' => 'CIENCIAS ECONOMICO ADMINISTRATIVAS', 'email' => 'ceconomico@tuxtepec.tecnm.mx', 'pass' => 'ceconomico', 'role' => 'Jefe de departamento'],
            ['name' => 'COMUNICACIÓN Y DIFUSION', 'email' => 'difusion@tuxtepec.tecnm.mx', 'pass' => 'difusion', 'role' => 'Jefe de departamento'],
            ['name' => 'DESARROLLO ACADEMICO', 'email' => 'desarrollo@tuxtepec.tecnm.mx', 'pass' => 'desarrollo', 'role' => 'Jefe de departamento'],
            ['name' => 'ELECTRICA Y ELECTRONICA', 'email' => 'electronica@tuxtepec.tecnm.mx', 'pass' => 'electronica', 'role' => 'Jefe de departamento'],
            ['name' => 'GESTION Y VINCULACION', 'email' => 'gestion@tuxtepec.tecnm.mx', 'pass' => 'gestiontec', 'role' => 'Jefe de departamento'],
            ['name' => 'QUIMICA Y BIOQUIMICA', 'email' => 'quimica@tuxtepec.tecnm.mx', 'pass' => 'quimicabio', 'role' => 'Jefe de departamento'],
            ['name' => 'RECURSOS FINANCIEROS', 'email' => 'financieros@tuxtepec.tecnm.mx', 'pass' => 'financieros', 'role' => 'Jefe de departamento'],
            ['name' => 'SISTEMAS Y COMPUTACION', 'email' => 'sistemas@tuxtepec.tecnm.mx', 'pass' => 'sistemas', 'role' => 'Jefe de departamento'],
            ['name' => 'CIENCIAS BASICAS', 'email' => 'cbasicas@tuxtepec.tecnm.mx', 'pass' => 'cbasicas', 'role' => 'Jefe de departamento'],
            ['name' => 'MANTENIMIENTO Y EQUIPO', 'email' => 'dme@tuxtepec.tecnm.mx', 'pass' => 'mantenimiento', 'role' => 'Jefe de departamento'],
            ['name' => 'METAL MECANICA', 'email' => 'mecanica@tuxtepec.tecnm.mx', 'pass' => 'mecanica', 'role' => 'Jefe de departamento'],
            ['name' => 'PLANEACION Y PRESUPUESTACION', 'email' => 'planeacion@tuxtepec.tecnm.mx', 'pass' => 'planeacion', 'role' => 'Jefe de departamento'],
            ['name' => 'MATERIALES Y DE SERVICIOS', 'email' => 'materiales@tuxtepec.tecnm.mx', 'pass' => 'materiales', 'role' => 'Jefe de departamento'],
            ['name' => 'DIVISION DE ESTUDIOS PROFESIONALES', 'email' => 'profesional@tuxtepec.tecnm.mx', 'pass' => 'profesional', 'role' => 'Jefe de departamento'],
            ['name' => 'SUBDIRECCION DE PLANEACION Y VINCULACION', 'email' => 'subplan@tuxtepec.tecnm.mx', 'pass' => 'subplaneacion', 'role' => 'Jefe de departamento'],
            ['name' => 'SUBDIRECCION ADMINISTRATIVA', 'email' => 'subadmv@tuxtepec.tecnm.mx', 'pass' => 'subadministrativa', 'role' => 'Jefe de departamento'],
            ['name' => 'SUBDIRECCION ACADEMICA', 'email' => 'subacad@tuxtepec.tecnm.mx', 'pass' => 'subacade', 'role' => 'Jefe de departamento'],
            ['name' => 'SERVICIOS ESCOLARES', 'email' => 'escolares@tuxtepec.tecnm.mx', 'pass' => 'escolares', 'role' => 'Jefe de departamento'],
            ['name' => 'CALIDAD', 'email' => 'sgc@tuxtepec.tecnm.mx', 'pass' => 'sgc123', 'role' => 'coordinación de calidad'],
            ['name' => 'CONTROLADOR DE DOCUMENTO', 'email' => 'cdsgc@tuxtepec.tecnm.mx', 'pass' => 'cdsgc123', 'role' => 'coordinación de calidad'],
        ];

        foreach ($usuarios as $u) {
            $user = User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'password' => Hash::make($u['pass']),
                    'locale' => 'es',
                ]
            );

            // Lógica para asignar ROLES
            if ($u['role'] === 'coordinación de calidad') {
                // Asignamos ambos roles: Calidad + Jefe de departamento
                $user->assignRole(['coordinación de calidad', 'Jefe de departamento']);
                
                // Asignamos las áreas: Coordinación(1), Ingreso(2), Académico(3), Egreso(5) y Planeación(7)
                $user->areas()->sync([1, 2, 3, 5, 7]);
            } else {
                // Para el resto (Super Admin o Jefes normales)
                $user->assignRole($u['role']);
                
                // Jefes normales solo llevan estas tres áreas
                if ($u['role'] === 'Jefe de departamento') {
                    $user->areas()->sync([2, 3, 5]);
                }
            }
        }
    }
}