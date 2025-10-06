<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Estado;
use Illuminate\Support\Facades\DB;
use Exception;
use QueryException; 

class EstadosController extends Controller
{
    
    public $status;    
    public $message;
    public $code;

    public function _contruct()
    {
        // 
    }

    /**
     * Metodo para listar todos los estados
     */
    public function index()
    {
        $response = [
            'status' => 'success',
            'message' => '',
            'data' => null,
            'code' => 200
        ];
        
        try {

            $estados = Estado::select('id','estado')->get();

            $response['data'] = $estados;

        } catch (QueryException $qe) {
            
            $response['status'] = 'error';
            $response['message'] = 'Error base de datos: ' . $qe->getMessage();
            $response['code'] = 500;
        } catch (Exception $e) {
            
            $response['status'] = 'error';
            $response['message'] = 'Error: ' . $e->getMessage();
            $response['code'] = 500;
        }

        return response()->json($response, $response['code']);        
    }

    /**
     * Metodo para la carga de estados (del api COPOMEX)
     */
    public function store()
    {

        $response = [
            'status' => 'success',
            'message' => 'Estados cargados correctamente',
            'data' => null,
            'code' => 201
        ];

        // Nueva sesión
        $ch = curl_init();

        try {

            $estados_cargados =  Estado::count();

            if ($estados_cargados > 0) {
                
                $this->status = 'already_loaded';
                $this->message = 'Los estados ya fueron cargados previamente';
                $this->code = 400;
                throw new Exception("Error Processing Request", 1);
            }

            $token = env('TOKEN_COPOMEX');

            // URL de la solicitud
            $url = 'https://api.copomex.com/query/get_estados?token=' . $token;

            // Opciones de la sesión
            curl_setopt($ch, CURLOPT_URL, $url); // Establece la URL
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Devuelve la respuesta como una cadena en lugar de mostrarla directamente
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json')); // Define el tipo de contenido, como JSON

            // Ejecuta la petición
            $response_data = curl_exec($ch);

            if ($response_data !== false) {

                $data = json_decode($response_data, true);

                $estados = $data['response']['estado'];

                DB::beginTransaction();

                foreach ($estados as $estado) {

                    Estado::create([
                        'estado' => $estado
                    ]);
                }

                DB::commit();

            } else {

                $error = curl_error($ch);
                $this->status = 'error';
                $this->message = 'Error en la solicitud cURL: ' . $error;
                $this->code = 500;
                throw new Exception("Error Processing Request", 1);
            }
        } catch (QueryException $qe) {
            
            $response['status'] = 'error';
            $response['message'] = 'Error base de datos: ' . $qe->getMessage();
            $response['code'] = 500;

            DB::rollBack();
        }catch (Exception $e) {
            
            $response['status'] = $this->status ? $this->status : 'error';
            $response['message'] = $this->message ? $this->message : 'Error: ' . $e->getMessage();
            $response['code'] = $this->code ? $this->code : 500;
        }

        // Cierra la sesión
        curl_close($ch);

        return response()->json($response, $response['code']);        
    }
}
