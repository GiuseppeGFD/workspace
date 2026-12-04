"""
Escribe una función es_palindromo(texto) que reciba una cadena de texto 
y devuelva True si es un palíndromo, o False en caso contrario.
Un palíndromo es una palabra o frase que se lee igual de izquierda 
a derecha que de derecha a izquierda (por ejemplo: "reconocer" o "Anita lava la tina").
Pista: puedes eliminar los espacios y convertir la cadena a minúsculas 
antes de compararla con su versión invertida. Recuerda que puedes invertir una cadena utilizando texto[::-1].
"""
import utiles_cadenas

def main():
    try:
        frase = input('Ingresa una frase: ')
        espalindromo = utiles_cadenas.comprobarPalindromo(frase)
        if (espalindromo):
            print(f'"{frase}" ES un palindromo')
        else:
            print(f'"{frase}" NO es un palindromo')
        
    except Exception as e:
        print(e)

if __name__ == '__main__':
    main()