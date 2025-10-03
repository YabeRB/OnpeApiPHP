<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class OnpeController extends Controller
{
    public function getDepartamentos($parametro)
    {
        if (strtolower($parametro) === 'nacional') {
            $detalle = [1, 25];
        } elseif (strtolower($parametro) === 'extranjero') {
            $detalle = [26, 30];
        } else {
            return response()->json(['message' => 'Parámetro inválido. Use "nacional" o "extranjero".'], 400);
        }

        $departamentos = DB::select('CALL sp_getDepartamentos(?, ?)', [$detalle[0], $detalle[1]]);

        if (empty($departamentos)) {
            return response()->json(['message' => 'No se encontraron departamentos'], 404);
        }

        return response()->json($departamentos);
    }

    public function getProvincias($idDepartamento)
    {
        if (is_numeric($idDepartamento)) {
            $provincias = DB::select('call sp_getProvincias(?)', [$idDepartamento]);

            if (empty($provincias)) {
                return response()->json(['message' => 'No se encontraron provincias para el departamento dado'], 404);
            }
            return response()->json($provincias);
        } else if (is_string($idDepartamento)) {
            $provincias = DB::select('call sp_getProvinciasByDepartamento(?)', [$idDepartamento]);
            if (empty($provincias)) {
                return response()->json(['message' => 'No se encontraron provincias para el departamento dado'], 404);
            }
            return response()->json($provincias);
        } else {
            return response()->json(['message' => 'Parámetro inválido. Use un ID numérico o el nombre del departamento.'], 400);
        }
    }

    public function getDistritos($idProvincia)
    {
        if (is_numeric($idProvincia)) {
            $distritos = DB::select('call sp_getDistritos(?)', [$idProvincia]);

            if (empty($distritos)) {
                return response()->json(['message' => 'No se encontraron distritos para la provincia dada'], 404);
            }
            return response()->json($distritos);
        } else if (is_string($idProvincia)) {
            $distritos = DB::select('call sp_getDistritosByProvincia(?)', [$idProvincia]);
            if (empty($distritos)) {
                return response()->json(['message' => 'No se encontraron distritos para la provincia dada'], 404);
            }
            return response()->json($distritos);
        } else {
            return response()->json(['message' => 'Parámetro inválido. Use un ID numérico o el nombre de la provincia.'], 400);
        }
    }
    public function getLocalVotacion($param1, $param2 = null)
    {
        if (is_numeric($param1) && $param2 === null) {  
            $locales = DB::select('call sp_getLocalesVotacion(?)', [$param1]);
        } elseif (is_string($param1) && $param2 !== null) {
            $locales = DB::select('call sp_getLocalesVotacionByDistrito(?, ?)', [$param1, $param2]);
        } else {
            return response()->json(['message' => 'Parámetros inválidos. Use un ID numérico o Provincia + Distrito.'], 400);
        }
        if (empty($locales)) {
            return response()->json(['message' => 'No se encontraron locales'], 404);
        }
        return response()->json($locales);
    }

    public function getGruposVotacion($param1, $param2 = null,$param3 = null)
    {
        if (is_numeric($param1) && $param2 === null && $param3 === null) {  
            $grupos = DB::select('call sp_getGruposVotacion(?)', [$param1]);
        }  elseif (is_string($param1) && is_string($param2) && is_string($param3)) {
            $grupos = DB::select('call sp_getGruposVotacionByProvinciaDistritoLocal(?, ?, ?)', [$param1, $param2, $param3]);
        } else {
            return response()->json(['message' => 'Parámetros inválidos. Use un ID numérico o Provincia + Distrito o Provincia + Distrito + Local.'], 400);
        }
        if (empty($grupos)) {
            return response()->json(['message' => 'No se encontraron grupos de votación'], 404);
        }
        return response()->json($grupos);
        
    }

    public function getGrupoVotacion($param1, $param2 = null, $param3 = null, $param4 = null , $param5 = null)
    {
        if (is_numeric($param1) && $param2 === null && $param3 === null && $param4 === null && $param5 === null) {  
            $grupo = DB::select('call sp_getGrupoVotacion(?)', [$param1]);
        }  elseif (is_string($param1) && is_string($param2)) {
            $grupo = DB::select('call sp_getGrupoVotacionByProvinciaDistritoLocalGrupo(?, ?, ?, ?,?)', [$param1, $param2, $param3, $param4, $param5]);
        } else {
            return response()->json(['message' => 'Parámetros inválidos. Use un ID numérico o Provincia + Distrito + Local + Código.'], 400);
        }
        if (empty($grupo)) {
            return response()->json(['message' => 'No se encontró el grupo de votación'], 404);
        }
        return response()->json($grupo);
        
    }

    public function getVotos($parametro){
        if (strtolower($parametro) === 'nacional') {
            $detalle = [1, 25];
        } elseif (strtolower($parametro) === 'extranjero') {
            $detalle = [26, 30];
        } else {
            return response()->json(['message' => 'Parámetro inválido. Use "nacional" o "extranjero".'], 400);
        }

        $votos = DB::select('call sp_getVotos(?, ?)', [$detalle[0], $detalle[1]]);

        if (empty($votos)) {
            return response()->json(['message' => 'No se encontraron departamentos'], 404);
        }

        return response()->json($votos);
    }

    public function getVotosByDepartamento($idDepartamento){
        $votos = DB::select('call sp_getVotosDepartamento(?)', [$idDepartamento]);
        if (empty($votos)) {
            return response()->json(['message' => 'No se encontraron votos para el departamento dado'], 404);
        }
        return response()->json($votos);
    }

    public function getVotosByProvincia($idProcvincia){
        $votos = DB::select('call sp_getVotosProvincia(?)', [$idProcvincia]);
        if (empty($votos)) {
            return response()->json(['message' => 'No se encontraron votos para el departamento dado'], 404);
        }
        return response()->json($votos);
    }
    

}






