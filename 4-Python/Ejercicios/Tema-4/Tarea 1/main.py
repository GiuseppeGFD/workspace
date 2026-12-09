"""Desarrolla un programa en Python que permita generar composiciones 
musicales aleatorias siguiendo las siguientes condiciones:"""
import utiles_melodia

def main():
    try:
        compases = utiles_melodia.pedirCompases()
        gusta = False
        melodia = ''

        while (not gusta):
            melodia = utiles_melodia.generarMelodia(compases)
            print('TU COMPOSICIÓN:')
            print(melodia)
            gusta = utiles_melodia.confirmarMelodia()

        melodiaCompleta = utiles_melodia.generarMelodiaCompleta(melodia)
        print('TU MELODÍA:')
        print(melodiaCompleta)
        print('¡Hasta luego!')
    except Exception as e:
        print(e)

if __name__ == '__main__':
    main()
