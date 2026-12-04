"""
Dado un nombre con espacios y mayúsculas desordenadas, 
como " aNA gARCÍA ", muéstralo limpio (sin espacios en 
los extremos y con cada palabra en mayúscula inicial) 
junto con su número de caracteres."""
import utiles_cadenas

def main():
    try:
        palabra = input('Introduce una frase mal escrita y espacios [ aNA gARCÍA ]:')
        respuesta = utiles_cadenas.limpiarCapitalizarNumCaracteres(palabra)
        print(respuesta)
    except Exception as e:
        print(e)

if __name__ == '__main__':
    main()