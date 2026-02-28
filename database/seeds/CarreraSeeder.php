<?php

use Illuminate\Database\Seeder;

use App\Carrera;

class CarreraSeeder extends Seeder
{
    
    public function run()
    {
        Carrera::create([
            'carrera'   => '(INST) TECNOLOGÍA EN PROCESAMIENTO INDUSTRIAL DE LA MADERA',
            'azul'      => '82.49',
            'verde'     => '94.15',
            'rojo'      => '53.8',
            'amarillo'  => '64.56',
            'prioridad' => '1',
        ]);

        Carrera::create([
            'carrera'   => '(INST) ADMINISTRACIÓN ADUANERA',
            'azul'      => '81.69',
            'verde'     => '95.31',
            'rojo'      => '54.46',
            'amarillo'  => '63.54',
            'prioridad' => '2',
        ]);

        Carrera::create([
            'carrera'   => '(INST) ADMINISTRACIÓN DE CENTROS INFANTILES',
            'azul'      => '75.86',
            'verde'     => '92.71',
            'rojo'      => '71.64',
            'amarillo'  => '54.79',
            'prioridad' => '3',
        ]);

        Carrera::create([
            'carrera'   => '(INST) CANTO',
            'azul'      => '45.11',
            'verde'     => '64.95',
            'rojo'      => '99.24',
            'amarillo'  => '85.7',
            'prioridad' => '4',
        ]);
        Carrera::create([
            'carrera'   => '(INST) DESARROLLO INFANTIL INTEGRAL',
            'azul'      => '52.84',
            'verde'     => '81.01',
            'rojo'      => '92.46',
            'amarillo'  => '68.69',
            'prioridad' => '5',
        ]);

        Carrera::create([
            'carrera'   => '(INST) DIRECCIÓN TÉCNICA DE FÚTBOL',
            'azul'      => '52.52',
            'verde'     => '80.53',
            'rojo'      => '70.03',
            'amarillo'  => '91.91',
            'prioridad' => '6',
        ]);

        Carrera::create([
            'carrera'   => '(INST) DISEÑO DE MODAS',
            'azul'      => '44.7',
            'verde'     => '62.58',
            'rojo'      => '89.39',
            'amarillo'  => '98.33',
            'prioridad' => '7',
        ]);

        Carrera::create([
            'carrera'   => '(INST) DISEÑO Y GESTION DE BASES DE DATOS',
            'azul'      => '81.69',
            'verde'     => '95.31',
            'rojo'      => '54.46',
            'amarillo'  => '63.54',
            'prioridad' => '8',
        ]);

        Carrera::create([
            'carrera'   => '(INST) DISEÑO Y MANTENIMIENTO DE REDES',
            'azul'      => '85.08',
            'verde'     => '97.1',
            'rojo'      => '46.24',
            'amarillo'  => '66.58',
            'prioridad' => '9',
        ]);

        Carrera::create([
            'carrera'   => '(INST) ENTRENAMIENTO DEPORTIVO',
            'azul'      => '55.84',
            'verde'     => '74.45',
            'rojo'      => '67',
            'amarillo'  => '97.71',
            'prioridad' => '10',
        ]);

        Carrera::create([
            'carrera'   => '(INST) ESTÉTICA INTEGRAL',
            'azul'      => '52.84',
            'verde'     => '66.04',
            'rojo'      => '83.66',
            'amarillo'  => '92.46',
            'prioridad' => '11',
        ]);
        Carrera::create([
            'carrera'   => '(INST) FLORICULTURA ',
            'azul'      => '53.64',
            'verde'     => '93.86',
            'rojo'      => '67.05',
            'amarillo'  => '80.45',
            'prioridad' => '12',
        ]);
        





    }
}
