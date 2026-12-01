""" Ejercicio 1
Dada la cadena s = "Programación", muestra: su primer carácter, 
el último, los tres primeros, los tres últimos y la cadena al revés.
Pista: recuerda que los índices negativos cuentan desde el final."""
import utiles_cadenas

def main():
    s = "Programación"
    try:
        primerCaracter = utiles_cadenas.mostrarPrimerCaracter(s)
        ultimoCaracter = utiles_cadenas.mostrarUltimoCaracter(s)
        tresPriUltReverse = utiles_cadenas.mostrarTresPrimerosUltimosYCadenaReverse(s)

        print(f'Primer carácter: {primerCaracter}')
        print(f'Último carácter: {ultimoCaracter}')
        print(f'Tres Primeros Tres Ultimos y Reverse: {tresPriUltReverse}')
    except Exception as e:
        print(e)

if __name__ == '__main__':
    main()