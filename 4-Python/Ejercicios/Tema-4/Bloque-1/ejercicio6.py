"""
Escribe una función es_dni_valido(dni) que compruebe 
que una cadena tiene formato de DNI: 8 dígitos seguidos 
de una letra. (No hace falta comprobar que la letra sea la correcta).
Pista: combina len(), rebanado, isdigit() e isalpha().
"""
import utiles_cadenas

def main():
    try:
        dni = input('Ingresa un dni: ')
        print(utiles_cadenas.validarDNI((dni)))
    except Exception as e:
        print(e)

if __name__ == '__main__':
    main()