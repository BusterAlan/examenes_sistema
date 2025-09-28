<?php

declare(strict_types=1);

namespace App\Controller;

class PagesController extends AppController
{
    public function dashboard()
    {
        $user = $this->Authentication->getIdentity();

        // Cargar estadísticas según el rol
        if ($user->role === 'administrador') {
            $this->fetchTable('Users');
            $this->fetchTable('Reactivos');

            $totalUsers = $this->Users->find()->count();
            $totalReactivos = $this->Reactivos->find()->count();
            $reactivosPorEspecialidad = $this->Reactivos->find()
                ->select(['area_especialidad', 'count' => $this->Reactivos->find()->func()->count('*')])
                ->groupBy('area_especialidad')
                ->toArray();

            $this->set(compact('totalUsers', 'totalReactivos', 'reactivosPorEspecialidad'));
        } else {
            $this->fetchTable('Reactivos');
            $misReactivos = $this->Reactivos->find()
                ->where(['user_id' => $user->id])
                ->count();
            $this->set(compact('misReactivos'));
        }

        $this->set(compact('user'));
    }
    public function display() {}
}
