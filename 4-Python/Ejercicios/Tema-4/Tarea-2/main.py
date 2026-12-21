
import random
 
"""Taller de Papá Noel: gestionar los juguetes disponibles, registrar los encargos de
los niños y controlar el proceso de fabricación."""
 
"""Datos iniciales"""
 
def crearCatalogo():
    return [
        ['Bicicleta', 5],
        ['Muñeca', 8],
        ['Construcciones', 6],
        ['Coche teledirigido', 4],
        ['Patinete', 5],
        ['Pelota', 10],
        ['Tren eléctrico', 3],
        ['Puzzle', 7],
        ['Cocina de juguete', 4],
        ['Disfraz de pirata', 6],
        ['Robot', 5],
        ['Juego de mesa', 8],
        ['Casa de muñecas', 3],
        ['Set de pinturas', 6],
        ['Dinosaurio', 7],
        ['Peluche de oso', 9],
        ['Balón de fútbol', 8],
        ['Instrumento musical', 4],
        ['Garaje de coches', 5],
        ['Juego de ciencia', 3]
    ]
 
"""Funciones de ayuda: pedir datos y buscar."""
 
def pedirEntero(mensaje):
    while True:
        try:
            return int(input(mensaje).strip())
        except ValueError:
            print('ERROR: introduce un número entero')
 
def elegirDeLista(lista, mensaje):
    for i in range(len(lista)):
        print(f' {i + 1}. {lista[i]}')
    while True:
        opcion = pedirEntero(mensaje)
        if (1 <= opcion <= len(lista)):
            return lista[opcion - 1]
        print('ERROR: opción no válida')
 
def buscarJuguete(catalogo, nombre):
    for juguete in catalogo:
        if (juguete[0].lower() == nombre.lower()):
            return juguete
    return None
 
def buscarDestinatario(destinatarios, nombre):
    for destinatario in destinatarios:
        if (destinatario.lower() == nombre.lower()):
            return destinatario
    return None
 
def buscarPorId(encargos, idBuscado):
    for encargo in encargos:
        if (encargo[0] == idBuscado):
            return encargo
    return None
 
def buscarPorDestinatario(encargos, nombre):
    for encargo in encargos:
        if (encargo[1].lower() == nombre.lower()):
            return encargo
    return None
 
def pedirEncargo(encargos):
    encargo = buscarPorId(encargos, pedirEntero('Id del encargo: '))
    if (encargo is None):
        print('No existe ningún encargo con ese id')
    return encargo
 
"""Encargos: registrar y generar. Al asignar un juguete se actualiza el stock."""
 
def siguienteId(encargos):
    mayor = 0
    for encargo in encargos:
        if (encargo[0] > mayor):
            mayor = encargo[0]
    return mayor + 1
 
def registrarEncargo(encargos, destinatario, juguete, prioridad, estado):
    encargos.append([siguienteId(encargos), destinatario, juguete[0], prioridad, estado])
    juguete[1] -= 1
 
def juguetesConStock(catalogo):
    disponibles = []
    for juguete in catalogo:
        if (juguete[1] > 0):
            disponibles.append(juguete)
    return disponibles
 
def generarEncargos(encargos, catalogo, destinatarios, prioridades, estados):
    cantidad = random.randint(10, 15)
    for destinatario in random.sample(destinatarios, cantidad):
        juguete = random.choice(juguetesConStock(catalogo))
        registrarEncargo(encargos, destinatario, juguete,
                         random.choice(prioridades), random.choice(estados))
 
"""Opciones 1, 2 y 3: consultas."""
 
def mostrarJuguetes(juguetes):
    if (len(juguetes) == 0):
        print('No hay juguetes')
    for juguete in juguetes:
        print(f'{juguete[0]}: {juguete[1]} unidades')
 
def juguetesAgotados(catalogo):
    agotados = []
    for juguete in catalogo:
        if (juguete[1] == 0):
            agotados.append(juguete)
    return agotados
 
def consultarCatalogo(catalogo):
    print(' 1. Todos  2. Con existencias  3. Agotados')
    match (pedirEntero('Opción: ')):
        case 1:
            mostrarJuguetes(catalogo)
        case 2:
            mostrarJuguetes(juguetesConStock(catalogo))
        case 3:
            mostrarJuguetes(juguetesAgotados(catalogo))
        case _:
            print('ERROR: opción no válida')
 
def mostrarEncargo(encargo):
    print(f'Id: {encargo[0]} | {encargo[1]} | {encargo[2]} | '
          f'Prioridad: {encargo[3]} | Estado: {encargo[4]}')
 
def mostrarFiltrados(encargos, posicion, valor):
    hay = False
    for encargo in encargos:
        if (encargo[posicion] == valor):
            mostrarEncargo(encargo)
            hay = True
    if (not hay):
        print('No hay encargos')
 
def consultarEncargos(encargos, estados, prioridades):
    print(' 1. Todos  2. Por estado  3. Por prioridad')
    match (pedirEntero('Opción: ')):
        case 1:
            if (len(encargos) == 0):
                print('No hay encargos')
            for encargo in encargos:
                mostrarEncargo(encargo)
        case 2:
            mostrarFiltrados(encargos, 4, elegirDeLista(estados, 'Estado: '))
        case 3:
            mostrarFiltrados(encargos, 3, elegirDeLista(prioridades, 'Número de opción: '))
        case _:
            print('ERROR: opción no válida')
 
def buscarEncargo(encargos):
    print(' 1. Por id  2. Por destinatario')
    match (pedirEntero('Opción: ')):
        case 1:
            encargo = pedirEncargo(encargos)
        case 2:
            encargo = buscarPorDestinatario(encargos, input('Destinatario: ').strip())
            if (encargo is None):
                print('Ese destinatario no tiene encargo')
        case _:
            print('ERROR: opción no válida')
            return
    if (encargo is not None):
        mostrarEncargo(encargo)
 
"""Opciones 4 a 7: modificar, añadir y eliminar."""
 
def modificarEstado(encargos, estados):
    encargo = pedirEncargo(encargos)
    if (encargo is not None):
        encargo[4] = elegirDeLista(estados, 'Nuevo estado: ')
        mostrarEncargo(encargo)
 
def modificarPrioridad(encargos, prioridades):
    encargo = pedirEncargo(encargos)
    if (encargo is not None):
        encargo[3] = elegirDeLista(prioridades, 'Número de opción: ')
        mostrarEncargo(encargo)
 
def anadirEncargo(encargos, catalogo, destinatarios, prioridades, estados):
    destinatario = buscarDestinatario(destinatarios, input('Destinatario: ').strip())
    if (destinatario is None):
        print('ERROR: el destinatario no está en la lista')
        return
    if (buscarPorDestinatario(encargos, destinatario) is not None):
        print('ERROR: ese destinatario ya tiene un encargo')
        return
    juguete = buscarJuguete(catalogo, input('Juguete: ').strip())
    if (juguete is None):
        print('ERROR: el juguete no está en el catálogo')
        return
    if (juguete[1] == 0):
        print('ERROR: no quedan unidades de ese juguete')
        return
    prioridad = elegirDeLista(prioridades, 'Número de opción: ')
    registrarEncargo(encargos, destinatario, juguete, prioridad, estados[0])
    print('Encargo registrado')
 
def eliminarEncargo(encargos, catalogo):
    encargo = pedirEncargo(encargos)
    if (encargo is not None):
        buscarJuguete(catalogo, encargo[2])[1] += 1
        encargos.remove(encargo)
        print('Encargo eliminado')
 
"""Opciones 8 y 9: estadísticas y destinatarios."""
 
def contarEncargos(encargos, posicion, valor):
    total = 0
    for encargo in encargos:
        if (encargo[posicion] == valor):
            total += 1
    return total
 
def mostrarMasSolicitado(encargos, catalogo):
    maximo = 0
    nombres = []
    for juguete in catalogo:
        veces = contarEncargos(encargos, 2, juguete[0])
        if (veces > maximo):
            maximo = veces
            nombres = [juguete[0]]
        elif (veces == maximo and veces > 0):
            nombres.append(juguete[0])
    if (maximo == 0):
        print('Juguete más solicitado: ninguno')
    else:
        print(f'Juguete más solicitado ({maximo}): {", ".join(nombres)}')
 
def mostrarEstadisticas(encargos, catalogo, destinatarios, prioridades, estados):
    print(f'Total de encargos: {len(encargos)}')
    for estado in estados:
        print(f'Encargos en estado {estado}: {contarEncargos(encargos, 4, estado)}')
    for prioridad in prioridades:
        print(f'Encargos de prioridad {prioridad}: {contarEncargos(encargos, 3, prioridad)}')
    mostrarMasSolicitado(encargos, catalogo)
    print('Juguetes sin existencias:')
    mostrarJuguetes(juguetesAgotados(catalogo))
    print(f'Destinatarios sin regalo: {len(destinatarios) - len(encargos)}')
 
def mostrarDestinatarios(destinatarios, encargos):
    for destinatario in destinatarios:
        if (buscarPorDestinatario(encargos, destinatario) is None):
            print(f'{destinatario}: sin encargo')
        else:
            print(f'{destinatario}: con encargo')
 
"""Menú y programa principal."""
 
def mostrarMenu():
    print('------------- Menu -------------')
    print(' 1. Consultar el catálogo')
    print(' 2. Consultar los encargos')
    print(' 3. Buscar un encargo')
    print(' 4. Modificar el estado')
    print(' 5. Modificar la prioridad')
    print(' 6. Añadir un encargo')
    print(' 7. Eliminar un encargo')
    print(' 8. Estadísticas')
    print(' 9. Destinatarios')
    print(' 0. Salir')
    print('--------------------------------')
 
def main():
    catalogo = crearCatalogo()
    destinatariosTexto = 'Laura;Marcos;Nadia;Pablo;Lucía;Diego;Carmen;Mario;Sofía;Hugo;Elena;Daniel;Paula;Álvaro;Claudia'
    destinatarios = destinatariosTexto.split(';')
    estados = ['Pendiente', 'En fabricación', 'Terminado']
    prioridades = [1, 2, 3]
    encargos = []
    generarEncargos(encargos, catalogo, destinatarios, prioridades, estados)
 
    print('El taller de Papá Noel')
    salir = False
    while (not salir):
        mostrarMenu()
        match (pedirEntero('Opción: ')):
            case 1:
                consultarCatalogo(catalogo)
            case 2:
                consultarEncargos(encargos, estados, prioridades)
            case 3:
                buscarEncargo(encargos)
            case 4:
                modificarEstado(encargos, estados)
            case 5:
                modificarPrioridad(encargos, prioridades)
            case 6:
                anadirEncargo(encargos, catalogo, destinatarios, prioridades, estados)
            case 7:
                eliminarEncargo(encargos, catalogo)
            case 8:
                mostrarEstadisticas(encargos, catalogo, destinatarios, prioridades, estados)
            case 9:
                mostrarDestinatarios(destinatarios, encargos)
            case 0:
                salir = True
                print('adios gracias')
            case _:
                print('ERROR: opción no válida')
 
if __name__ == '__main__':
    main()
 