""" Ejercicio 2
Escribe una función contar_vocales(texto) que devuelva 
cuántas vocales tiene una cadena, sin distinguir mayúsculas.
Pista: recorre la cadena en minúsculas y usa el operador in."""
import utiles_cadenas

def main():
    s = input('Introduce una palabra:')
    try:
        numeroVocals = utiles_cadenas.contarVocales(s)
        print(f'La palabra {s} tiene {numeroVocals} vocales')
    except Exception as e:
        print(e)

if __name__ == '__main__':
    main()