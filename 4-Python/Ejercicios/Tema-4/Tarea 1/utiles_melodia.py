import random

"""Número de compases: el programa solicitará al usuario el número de compases que desea generar. 
Cada compás estará formado por cuatro notas musicales. El valor introducido deberá ser un número 
entero positivo. Si el dato introducido no es válido (no es numérico, contiene decimales o es menor 
o igual que cero), el programa deberá mostrar un mensaje de error y volver a solicitarlo hasta que 
e introduzca un valor correcto."""

def pedirCompases():
    while True:
        dato = input('Introduce la cantidad de compases que quieres generar: ').strip()
        if (dato.isdigit() and int(dato) > 0):
            return int(dato)
        else:
            print('ERROR: introduce un entero positivo')

"""Generación de notas: las notas musicales se seleccionarán aleatoriamente entre las siguientes: DO, RE, MI, FA, SOL, LA y SI."""

def notaAleatoria():
    match (random.randint(1, 7)):
        case 1:
            return 'DO'
        case 2:
            return 'RE'
        case 3:
            return 'MI'            
        case 4:
            return 'FA'
        case 5:
            return 'SOL'
        case 6:
            return 'LA'
        case 7:
            return 'SI'
        case _:
            raise ValueError('ERROR: en la generacion aleatoria en match-case de [notaAleatoria()]')

"""Representación de las notas, separación de compases (|) y cierre melódico."""

def generarMelodia(compases):
    melodia = ''
    primeraNota = ''
    totalNotas = compases * 4

    for i in range(1, totalNotas + 1):
        if (i == 1):
            nota = notaAleatoria()
            primeraNota = nota
        elif (i == totalNotas):
            nota = primeraNota
        else:
            nota = notaAleatoria()

        if (melodia == ''):
            melodia = nota
        else:
            melodia += ' ' + nota

        if (i % 4 == 0 and i < totalNotas):
            melodia += ' ' + chr(124)

    return melodia

"""Generación de nuevas composiciones: el programa preguntará al usuario si le gusta (SI/NO)."""

def confirmarMelodia():
    while True:
        respuesta = input('¿Te gusta? (SI oNO): ').strip().upper()
        if (respuesta == 'SI'):
            return True
        elif (respuesta == 'NO'):
            return False
        else:
            raise ValueError('ERROR: introduce SI o NO [en confirmarMelodia()]')

"""Composición simétrica y finalización (||): invierte el orden de las notas de la melodía original."""

def generarSimetrica(melodia):
    simetrica = ''
    notaActual = ''

    for caracter in melodia + ' ':
        if (caracter != ' '):
            notaActual += caracter
        elif (notaActual != ''):
            if (simetrica == ''):
                simetrica = notaActual
            else:
                simetrica = notaActual + ' ' + simetrica
            notaActual = ''

    return simetrica

def generarMelodiaCompleta(melodia):
    simetrica = generarSimetrica(melodia)
    return f'{melodia} {chr(124)} {simetrica} {chr(124) * 2}'
