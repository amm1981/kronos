<table>
    <!-- Filas 1 a 5: Cabecera Estática -->
    <tr>
        <td colspan="4" style="font-weight: bold; font-size: 11px;">DIAMOND BRIDGE S.A.C</td>
        <td rowspan="5" style="text-align: center; vertical-align: middle;"></td>
    </tr>
    <tr>
        <td colspan="4" style="font-size: 11px;">RUC N° 20605814957</td>
    </tr>
    <tr>
        <td colspan="4" style="font-size: 11px;">DOMICILIO FISCAL: MLC. GRAN ALMIRANTE GRAU N° 175 DPTO 601 CHORRILLOS - LIMA - LIMA</td>
    </tr>
    <tr>
        <td colspan="4" style="font-size: 11px;">ANEXO DEL ESTABLECIMIENTO: FND. ESCONDIDA S/N EL CARMEN - CHINCHA - ICA</td>
    </tr>
    <tr>
        <td colspan="4"></td>
    </tr>
    
    <!-- Filas 6 y 7: Títulos -->
    <tr>
        <td colspan="5" style="font-weight: bold; text-align: center; font-size: 12px; border: 1px solid #000000; background-color: #C5D9F1;">
            REGISTRO DE CONTROL DE INGRESO Y SALIDA DE TRABAJADORES
        </td>
    </tr>
    <tr>
        <td colspan="5" style="text-align: center; font-size: 11px; border: 1px solid #000000; background-color: #C5D9F1;">
            D.S N° 004-2006-TR MODIF. D.S. N° 011-2006-TR
        </td>
    </tr>
    
    <!-- Fila 8: Datos del Trabajador -->
    <tr>
        <td colspan="5" style="font-size: 11px; border: 1px solid #000000;">DATOS DEL TRABAJADOR</td>
    </tr>
    
    <tr>
        <td style="border-left: 1px solid #000000;"></td>
        <td></td>
        <td></td>
        <td></td>
        <td style="border-right: 1px solid #000000;"></td>
    </tr>

    <!-- Datos -->
    <tr>
        <td style="font-size: 11px; border-left: 1px solid #000000;">APELLIDOS</td>
        <td colspan="3" style="font-weight: bold; font-size: 11px; border-bottom: 1px solid #000000;">{{ strtoupper($trabajador->apellidos) }}</td>
        <td style="border-right: 1px solid #000000;"></td>
    </tr>
    <tr>
        <td style="font-size: 11px; border-left: 1px solid #000000;">NOMBRES</td>
        <td colspan="3" style="font-weight: bold; font-size: 11px; border-bottom: 1px solid #000000;">{{ strtoupper($trabajador->nombres) }}</td>
        <td style="border-right: 1px solid #000000;"></td>
    </tr>
    <tr>
        <td style="font-size: 11px; border-left: 1px solid #000000;">DNI</td>
        <td colspan="2" style="font-weight: bold; font-size: 11px; border-bottom: 1px solid #000000;">{{ $trabajador->dni }}</td>
        <td colspan="2" style="font-size: 11px; text-align: right; border-right: 1px solid #000000;">MES/PERIODO: {{ $periodo }}</td>
    </tr>
    
    <tr>
        <td style="border-left: 1px solid #000000; border-bottom: 1px solid #000000;"></td>
        <td style="border-bottom: 1px solid #000000;"></td>
        <td style="border-bottom: 1px solid #000000;"></td>
        <td style="border-bottom: 1px solid #000000;"></td>
        <td style="border-right: 1px solid #000000; border-bottom: 1px solid #000000;"></td>
    </tr>
    <tr>
        <td colspan="5"></td>
    </tr>

    <!-- Cabecera de Tabla -->
    <tr>
        <td style="font-weight: bold; text-align: center; border: 1px solid #000000; font-size: 10px;">FECHA</td>
        <td style="font-weight: bold; text-align: center; border: 1px solid #000000; font-size: 10px;">HORA DE INGRESO</td>
        <td style="font-weight: bold; text-align: center; border: 1px solid #000000; font-size: 10px;">HORA DE SALIDA</td>
        <td style="font-weight: bold; text-align: center; border: 1px solid #000000; font-size: 10px;">FIRMA</td>
        <td style="font-weight: bold; text-align: center; border: 1px solid #000000; font-size: 10px;">OBSERVACIONES</td>
    </tr>

    <!-- Días del Mes/Periodo -->
    @foreach ($fechas as $fechaObj)
        @php
            $fechaD = \Carbon\Carbon::parse($fechaObj);
            $marca = $marcas[$fechaObj] ?? null;
            
            // Usando hora real
            $ingresoReal = $marca && $marca->hora_entrada ? \Carbon\Carbon::parse($marca->hora_entrada)->format('H:i') : '';
            $salidaReal = $marca && $marca->hora_salida ? \Carbon\Carbon::parse($marca->hora_salida)->format('H:i') : '';
            
            $observacion = '';
            if ($marca) {
                if ($marca->estado_asistencia === 'Faltó') {
                    $observacion = 'Falta';
                } elseif ($marca->estado_asistencia === 'Descanso') {
                    $observacion = 'Descanso';
                } elseif ($marca->minutos_tardanza > 0) {
                    $observacion = 'Tardanza: ' . $marca->minutos_tardanza . ' min';
                }
            }
        @endphp
        <tr>
            <td style="text-align: right; border: 1px solid #000000; font-size: 11px;">{{ $fechaD->format('j/m/Y') }}</td>
            <td style="text-align: center; border: 1px solid #000000; font-size: 11px;">{{ $ingresoReal }}</td>
            <td style="text-align: center; border: 1px solid #000000; font-size: 11px;">{{ $salidaReal }}</td>
            <td style="border: 1px solid #000000;"></td>
            <td style="text-align: left; border: 1px solid #000000; font-size: 11px;">{{ $observacion }}</td>
        </tr>
    @endforeach

    <tr>
        <td colspan="5"></td>
    </tr>
    <tr>
        <td colspan="5"></td>
    </tr>
    
    <!-- Firma RRHH -->
    <tr>
        <td colspan="1"></td>
        <td colspan="3" style="border-top: 1px solid #000000; font-weight: bold; text-align: center; font-size: 11px;">RRHH</td>
        <td colspan="1"></td>
    </tr>
</table>
