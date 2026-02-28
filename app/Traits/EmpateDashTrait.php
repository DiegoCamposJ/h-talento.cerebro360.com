<?php
namespace App\Traits;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;



trait EmpateDashTrait
{
    public function Empate($v1, $v2, $v3, $v4)
    {
        //dd($v1, $v2, $v3, $v4);
        // $evaluacion = DB::table('evaluaciones')
        //     ->select('evaluaciones.*')
        //     ->where('id',$id)
        //     ->first();

        // $evaluacion = DB::select("SELECT * FROM cerebro_app.evaluaciones where id=$id and estado='FINALIZADA'
        // and (v1=v2 or v1=v3 or v1=v4 or v2=v3 or v2=v4 or v3=v4)");
        $inc = 1;
        $valoresCuadrantes = [$v1, $v2, $v3, $v4];

        if ($v1 == $v2 or $v1 == $v3 or $v1 == $v4 or $v2 == $v3 or $v2 == $v4 or $v3 == $v4) {
            //dd('ingresoooo');
            $v1_aux = $v1;
            $v2_aux = $v2;
            $v3_aux = $v3;
            $v4_aux = $v4;



            //EMPATE 4 VARIABLES
            if (($v1 == $v2) && ($v2 == $v3) && ($v3 == $v4)) {
                $optRnd = rand(1, 4);
                if ($optRnd == 1) {
                    $v1_aux = $v1 + 3;
                    $v2_aux = $v2;
                    $v3_aux = $v3 - 1;
                    $v4_aux = $v4 - 2;
                }
                if ($optRnd == 2) {
                    $v1_aux = $v1;
                    $v2_aux = $v2 + 3;
                    $v3_aux = $v3 - 1;
                    $v4_aux = $v4 - 2;
                }
                if ($optRnd == 3) {
                    $v1_aux = $v1 - 2;
                    $v2_aux = $v2 - 1;
                    $v3_aux = $v3 + 3;
                    $v4_aux = $v4;
                }
                if ($optRnd == 4) {
                    $v1_aux = $v1 - 2;
                    $v2_aux = $v2 - 1;
                    $v3_aux = $v3;
                    $v4_aux = $v4 + 3;
                }
            } else {
                //EMPATE 3 VARIABLES CASO 1
                if (($v1 == $v2) && ($v2 == $v3)) {
                    $optRnd = rand(1, 3);
                    if ($optRnd == 1) {
                        $v1_aux = $v1 + 3;
                        $v2_aux = $v2 - 1;
                        $v3_aux = $v3 - 2;
                    }

                    if ($optRnd == 2) {
                        $v1_aux = $v1 - 2;
                        $v2_aux = $v2 + 3;
                        $v3_aux = $v3 - 1;
                    }

                    if ($optRnd == 3) {
                        $v1_aux = $v1 - 1;
                        $v2_aux = $v2 - 2;
                        $v3_aux = $v3 + 3;
                    }
                } else {
                    //EMPATE 3 VARIABLES  CASO 2
                    if (($v1 == $v3) && ($v3 == $v4)) {
                        $optRnd = rand(1, 3);
                        if ($optRnd == 1) {
                            $v1_aux = $v1 + 3;
                            $v3_aux = $v3 - 1;
                            $v4_aux = $v4 - 2;
                        }

                        if ($optRnd == 2) {
                            $v1_aux = $v1 - 2;
                            $v3_aux = $v3 + 3;
                            $v4_aux = $v4 - 1;
                        }

                        if ($optRnd == 3) {
                            $v1_aux = $v1 - 1;
                            $v3_aux = $v3 - 2;
                            $v4_aux = $v4 + 3;
                        }
                    } else {
                        //EMPATE 3 VARIABLES  CASO 3
                        if (($v2 == $v3) && ($v3 == $v4)) {
                            $optRnd = rand(1, 3);
                            if ($optRnd == 1) {
                                $v2_aux = $v2 + 3;
                                $v3_aux = $v3 - 1;
                                $v4_aux = $v4 - 2;
                            }

                            if ($optRnd == 2) {
                                $v2_aux = $v2 - 2;
                                $v3_aux = $v3 + 3;
                                $v4_aux = $v4 - 1;
                            }

                            if ($optRnd == 3) {
                                $v2_aux = $v2 - 1;
                                $v3_aux = $v3 - 2;
                                $v4_aux = $v4 + 3;
                            }
                        } else {
                            //EMPATE 3 VARIABLES  CASO 4
                            if (($v1 == $v2) && ($v2 == $v4)) {
                                $optRnd = rand(1, 3);
                                if ($optRnd == 1) {
                                    $v1_aux = $v1 + 1;
                                    $v2_aux = $v2;
                                    $v4_aux = $v4 - 1;
                                }

                                if ($optRnd == 2) {
                                    $v1_aux = $v1 - 1;
                                    $v2_aux = $v2 + 1;
                                    $v4_aux = $v4;
                                }

                                if ($optRnd == 3) {
                                    $v1_aux = $v1;
                                    $v2_aux = $v2 - 1;
                                    $v4_aux = $v4 + 1;
                                }

                            } else { //EMPATE 2 VARIABLES
                                $optRnd = rand(1, 2);

                                if ($v1 == $v2) {

                                    if ($optRnd == 1) {
                                        $v1_aux = $v1 + $inc;
                                        $v2_aux = $v2 - $inc;
                                    } else {
                                        $v1_aux = $v1 - $inc;
                                        $v2_aux = $v2 + $inc;
                                    }
                                } else {
                                    if ($v1 == $v3) {
                                        if ($optRnd == 1) {
                                            $v1_aux = $v1 + $inc;
                                            $v3_aux = $v3 - $inc;
                                        } else {
                                            $v1_aux = $v1 - $inc;
                                            $v3_aux = $v3 + $inc;
                                        }
                                    } else {
                                        if ($v1 == $v4) {
                                            if ($optRnd == 1) {
                                                $v1_aux = $v1 + $inc;
                                                $v4_aux = $v4 - $inc;
                                            } else {
                                                $v1_aux = $v1 - $inc;
                                                $v4_aux = $v4 + $inc;
                                            }
                                        } else {
                                            if ($v2 == $v3) {
                                                if ($optRnd == 1) {
                                                    $v2_aux = $v2 + $inc;
                                                    $v3_aux = $v3 - $inc;
                                                } else {
                                                    $v2_aux = $v2 - $inc;
                                                    $v3_aux = $v3 + $inc;
                                                }
                                            } else {
                                                if ($v2 == $v4) {
                                                    if ($optRnd == 1) {
                                                        $v2_aux = $v2 + $inc;
                                                        $v4_aux = $v4 - $inc;
                                                    } else {
                                                        $v2_aux = $v2 - $inc;
                                                        $v4_aux = $v4 + $inc;
                                                    }
                                                } else {
                                                    if ($v3 == $v4) {
                                                        if ($optRnd == 1) {
                                                            $v3_aux = $v3 + $inc;
                                                            $v4_aux = $v4 - $inc;
                                                        } else {
                                                            $v3_aux = $v3 - $inc;
                                                            $v4_aux = $v4 + $inc;
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }

                }
            }

            // $affected = DB::table('evaluaciones')
            // ->where('id', $id)
            // ->update(['v1' => $v1_aux,
            //           'v2' => $v2_aux,
            //           'v3' => $v3_aux,
            //           'v4' => $v4_aux ]);

            $valoresCuadrantes = [$v1_aux, $v2_aux, $v3_aux, $v4_aux];

        }
        return $valoresCuadrantes;
    }



}
