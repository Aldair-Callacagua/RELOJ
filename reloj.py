while True:
    entrada = input("Hora en espejo (hh:mm) o 'salir': ").strip()
    
    if entrada.lower() in ['salir', 'exit', 'q']:
        print("¡Chao!")
        break
    partes = entrada.split(':')
    if len(partes) == 2 and partes[0].isdigit() and partes[1].isdigit():
        h, m = int(partes[0]), int(partes[1])
        if 1 <= h <= 12 and 0 <= m < 60:
            nueva_h = (12 - h) if m == 0 else (11 - h)
            nueva_m = 0 if m == 0 else (60 - m)
            if nueva_h <= 0:
                nueva_h += 12
            print(f"Hora real: {nueva_h:02d}:{nueva_m:02d}")
        else:
            print("Usa hh:mm (1-12 para horas, 0-59 para minutos)")
    else:
        print("Formato incorrecto. Usa hh:mm (ej: 03:45)")