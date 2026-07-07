import socket
import threading
import sys
import time

ports = {
    1: {'port': 4371, 'socket': None, 'running': False, 'name': 'Puerta Principal'},
    2: {'port': 4372, 'socket': None, 'running': False, 'name': 'Taller'},
    3: {'port': 4373, 'socket': None, 'running': False, 'name': 'Producción'}
}

def start_server(reloj_id):
    info = ports[reloj_id]
    if info['running']:
        print(f"[*] El Reloj {reloj_id} ({info['name']}) ya está ENCENDIDO.")
        return

    try:
        s = socket.socket(socket.AF_INET, socket.SOCK_STREAM)
        s.setsockopt(socket.SOL_SOCKET, socket.SO_REUSEADDR, 1)
        s.bind(('127.0.0.1', info['port']))
        s.listen(5)
        info['socket'] = s
        info['running'] = True
        print(f"[+] Reloj {reloj_id} ({info['name']}) ENCENDIDO en el puerto {info['port']}")
        
        threading.Thread(target=accept_connections, args=(s, reloj_id), daemon=True).start()
    except Exception as e:
        print(f"[-] Error al iniciar el Reloj {reloj_id}: {e}")

def accept_connections(s, reloj_id):
    while ports[reloj_id]['running']:
        try:
            s.settimeout(1.0)
            conn, addr = s.accept()
            # conn.sendall(b"OK")
            conn.close()
        except socket.timeout:
            continue
        except Exception:
            break

def stop_server(reloj_id):
    info = ports[reloj_id]
    if not info['running']:
        print(f"[*] El Reloj {reloj_id} ({info['name']}) ya está APAGADO.")
        return
    
    info['running'] = False
    if info['socket']:
        info['socket'].close()
        info['socket'] = None
    print(f"[-] Reloj {reloj_id} ({info['name']}) APAGADO (Puerto {info['port']} cerrado)")

def main():
    print("========================================")
    print("  Simulador de Relojes Biométricos")
    print("========================================")
    
    # Iniciar todos por defecto
    for i in ports:
        start_server(i)
        
    print("\nComandos:")
    print("Escribe '1', '2' o '3' para alternar (apagar/encender) cada reloj.")
    print("Escribe 'estado' para ver cuáles están activos.")
    print("Escribe 'q' para salir.\n")
    
    while True:
        try:
            cmd = input("Comando > ").strip().lower()
            if cmd == 'q':
                break
            elif cmd == 'estado':
                for i, info in ports.items():
                    estado = "ENCENDIDO" if info['running'] else "APAGADO"
                    print(f"  {i}: {info['name']} ({info['port']}) -> {estado}")
            elif cmd in ['1', '2', '3']:
                reloj_id = int(cmd)
                if ports[reloj_id]['running']:
                    stop_server(reloj_id)
                else:
                    start_server(reloj_id)
            elif cmd != '':
                print("Comando no reconocido.")
        except KeyboardInterrupt:
            break
            
    print("Saliendo del simulador...")
    for i in ports:
        if ports[i]['running']:
            stop_server(i)

if __name__ == '__main__':
    main()
