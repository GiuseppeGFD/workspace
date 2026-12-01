# EJERCICIO 1: su primer carácter, el último, los tres primeros, los tres últimos y la cadena al revés.
def mostrarPrimerCaracter(s):
    return s[0]

def mostrarUltimoCaracter(s):
    return s[-1]

def mostrarTresPrimerosUltimosYCadenaReverse(s):
    return s[0:3] + ' '+s[-3:] + ' '+ s[::-1]

# contar_vocales(texto) que devuelva cuántas vocales tiene una cadena
def contarVocales(s):
    palabra = s.lower()
    vocales = 'aeiou'
    cont = 0
    for letra in palabra:
        if (letra in vocales):
            cont += palabra.count(letra)
    return cont
