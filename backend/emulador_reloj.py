import tkinter as tk
from tkinter import messagebox
import requests
from datetime import datetime
import os

API_BASE_URL = os.getenv("RELOJ_API_BASE_URL", "http://127.0.0.1:8000/api/reloj")
API_TOKEN = os.getenv("RELOJ_API_TOKEN")

def reloj_headers():
    if not API_TOKEN:
        return {}

    return {"X-Reloj-Token": API_TOKEN}

def marcar_asistencia():
    dni = entry_dni.get().strip()
    if not dni:
        messagebox.showwarning("Aviso", "Por favor ingrese el DNI del trabajador.")
        return
    
    try:
        # Enviar petición POST al API en Laravel
        response = requests.post(f"{API_BASE_URL}/marcar", json={"dni": dni}, headers=reloj_headers())
        data = response.json()
        
        if response.status_code == 200 and data.get('success'):
            tipo = data['data']['tipo']
            hora = data['data']['hora']
            nombre = data['data']['trabajador']
            
            msg = f"¡{tipo} REGISTRADA!\n\nTrabajador: {nombre}\nHora: {hora}"
            messagebox.showinfo("Asistencia Exitosa", msg)
            entry_dni.delete(0, tk.END) # Limpiar input
        else:
            messagebox.showerror("Error", data.get('message', 'Error desconocido'))
            
    except requests.exceptions.ConnectionError:
        messagebox.showerror("Error de Conexión", f"No se pudo conectar al servidor Laravel.\nVerifique que 'php artisan serve' esté corriendo en {API_BASE_URL}")
    except Exception as e:
        messagebox.showerror("Error Crítico", f"Ocurrió un problema inesperado:\n{e}")

def generar_historial():
    if not messagebox.askyesno("Confirmar Generación", "¿Está seguro que desea generar el historial aleatorio para todos los trabajadores activos?\n\nEl sistema simulará marcas desde el día 1 del mes actual hasta el día de hoy. Esto puede demorar unos segundos."):
        return
        
    btn_generar.config(state=tk.DISABLED, text="Procesando... por favor espere")
    root.update()
    
    try:
        response = requests.post(f"{API_BASE_URL}/generar-historial", headers=reloj_headers())
        data = response.json()
        
        if response.status_code == 200 and data.get('success'):
            messagebox.showinfo("Operación Completada", data.get('message', 'Generado correctamente.'))
        else:
            messagebox.showerror("Error", data.get('message', 'Error al generar historial.'))
            
    except requests.exceptions.ConnectionError:
        messagebox.showerror("Error de Conexión", "No se pudo conectar al servidor Laravel.")
    finally:
        btn_generar.config(state=tk.NORMAL, text="Generar Historial de Prueba")

# ================== INTERFAZ GRÁFICA ================== #
root = tk.Tk()
root.title("Terminal Biométrico Virtual")
root.geometry("450x450")
root.configure(bg="#1f2937") # Gris oscuro tipo Tailwind
root.resizable(False, False)

# Título Superior
tk.Label(root, text="SISTEMA DE ASISTENCIA", font=("Arial", 14, "bold"), fg="#9ca3af", bg="#1f2937").pack(pady=(20, 0))

# Reloj Digital
label_hora = tk.Label(root, text="00:00:00", font=("Courier", 45, "bold"), fg="#10b981", bg="#111827", width=12)
label_hora.pack(pady=10)

def update_clock():
    now = datetime.now().strftime("%H:%M:%S")
    label_hora.config(text=now)
    root.after(1000, update_clock) # Actualizar cada segundo

update_clock()

# Contenedor Principal
frame = tk.Frame(root, bg="#1f2937")
frame.pack(pady=10)

tk.Label(frame, text="Ingrese DNI:", font=("Arial", 12), fg="white", bg="#1f2937").pack()
entry_dni = tk.Entry(frame, font=("Arial", 24), justify="center", width=12, bg="#374151", fg="white", insertbackground="white")
entry_dni.pack(pady=10)

# Bind Enter key to button
root.bind('<Return>', lambda event: marcar_asistencia())

btn_marcar = tk.Button(frame, text="MARCAR ASISTENCIA", font=("Arial", 14, "bold"), bg="#3b82f6", fg="white", activebackground="#2563eb", activeforeground="white", cursor="hand2", command=marcar_asistencia, padx=20, pady=10, borderwidth=0)
btn_marcar.pack(pady=5)

# Separador
tk.Label(root, text="──────────────────────────────", fg="#4b5563", bg="#1f2937").pack(pady=(15, 5))

# Botón Generador
btn_generar = tk.Button(root, text="Generar Historial de Prueba (Mes Actual)", font=("Arial", 10), bg="#4b5563", fg="white", activebackground="#374151", activeforeground="white", cursor="hand2", command=generar_historial, borderwidth=0, padx=10, pady=5)
btn_generar.pack()

# Iniciar Loop de Interfaz
root.mainloop()
