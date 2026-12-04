""" ESTO ES SIN IA TONTOS TONTITOS TONTOTES (ME DUELE LA CABEZA)"""

# EJERCICIO 1: su primer carácter, el último, los tres primeros, los tres últimos y la cadena al revés.
def mostrarPrimerCaracter(s):
    return s[0]

def mostrarUltimoCaracter(s):
    return s[-1]

def mostrarTresPrimerosUltimosYCadenaReverse(s):
    return s[0:3] + ' '+s[-3:] + ' '+ s[::-1]

# EJERCICIO 2: contar_vocales(texto) que devuelva cuántas vocales tiene una cadena
def contarVocales(s):
    palabra = s.lower()
    vocales = 'aeiouáéíóúü'
    cont = 0
    for letra in palabra:
        if (letra in vocales):
            cont += 1
    return cont

# EJERCICIO 3: Limpiar y capitalizar
def limpiarCapitalizarNumCaracteres(varPalabra):
    return print(f'{varPalabra.strip().title()} tiene {len(varPalabra.strip())} caracteres')

# EJERCICIO 4: Obtener iniciales de un nombre completo
def obtenerIniciales(palabra):
    respuesta = ''
    varPalabra = palabra.lower().title()
    for letra in varPalabra:
        if (letra.isupper()):
            respuesta += letra + '.'
    return respuesta

# EJERCICIO 5: censurar email
def censurarMail(mail):
    resultadoCensurado = ''
    if (mail.find('@') != -1 and mail.count('@') == 1):
        maildividido = mail.split('@')
        return print(f'{maildividido[0][0]}{'*'*len(maildividido[0][1:])}@{maildividido[1]}')
    else:
        raise ValueError('ERROR: introduce un correo valido')

# EJERCICIO 6: validar DNI (No se valida la letra)
def validarDNI(dni):
    if (len(dni) == 8 and dni[7].isalpha() and dni[0:6].isdigit()):
        print('DNI valido')
    else:
        raise ValueError('ERROR: DNI no valido')

# EJERCICIO 7: comprobar palindromos
def comprobarPalindromo(frase):
    letrasLimpiar = '.,;:"() '
    frase = frase.lower().strip()

    for letra in letrasLimpiar:
       fraseLimpia = frase.replace(letra,'')

    fraseReves = fraseLimpia[::-1]
    if (fraseLimpia == fraseReves):
        return True
    else:
        return False