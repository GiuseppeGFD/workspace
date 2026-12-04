"""
Dada una cadena con un nombre completo (por ejemplo " ana garcía lópez "), 
obtén sus iniciales en mayúscula separadas por puntos: A.G.L.
Pista: una letra es inicial cuando no es un espacio y el carácter anterior sí lo es.
"""
import utiles_cadenas

def main():
    try:
        palabra = input('Introduce tu nombre completo:')
        print(utiles_cadenas.obtenerIniciales(palabra))
    except Exception as e:
        print(e)

if __name__ == '__main__':
    main()