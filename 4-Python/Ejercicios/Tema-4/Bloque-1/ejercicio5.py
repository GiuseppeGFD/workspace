"""
Escribe una función ocultar_email(email) que muestre solo la primera 
letra del usuario y sustituya el resto por asteriscos, manteniendo el 
dominio: "ana.garcia@correo.es" → "a*********@correo.es".
Pista: localiza la @ con find() y usa rebanado y repetición (*).
"""
import utiles_cadenas

def main():
    try:
        correo = input('Introduce un correo: ')
        print('Correo censurado:')
        print(utiles_cadenas.censurarMail(correo))
    except Exception as e:
        print(e)

if __name__ == '__main__':
    main()