include("tictactoe.jl")

table = []
figure = Dict(-1 => "O", 1 => "X", 0 => " ")

for x = 1:3
    push!(table, [])
    for y = 1:3
        new_state = TicTacToe.State(x, y, 0)
        push!(table[x], new_state)
    end
end

while true
    global table
    # run(`cmd /c cls`)
    println()
    println()
    for x = 1:3
        simbolo1 = figure[table[x][1].over]
        simbolo2 = figure[table[x][2].over]
        simbolo3 = figure[table[x][3].over]
        println("       |       |       ")
        println("   $simbolo1   |   $simbolo2   |   $simbolo3   ")
        println("       |       |       ")
        if (x !== 3)
            println("-----------------------")
        end
    end

    println()
    vencedor = TicTacToe.endGame(table)
    if (vencedor !== false)
        println(vencedor)
        break
    end

    println()
    println("JOGAR (X)")
    println()
    println("DEFINIR LINHA (1 - 3): ")
    i = parse(Int, readline())
    println("DEFINIR COLUNA (1 - 3): ")
    j = parse(Int, readline())

    table = deepcopy(TicTacToe.play(table, [i, j], 1))
    run(`cmd /c cls`)
    println()
    println()
    for x = 1:3
        simbolo1 = figure[table[x][1].over]
        simbolo2 = figure[table[x][2].over]
        simbolo3 = figure[table[x][3].over]
        println("       |       |       ")
        println("   $simbolo1   |   $simbolo2   |   $simbolo3   ")
        println("       |       |       ")
        if (x !== 3)
            println("-----------------------")
        end
    end

    println()
    vencedor = TicTacToe.endGame(table)
    if (vencedor !== false)
        println(vencedor)
        break
    end
    println()
    println()
    println("CONTINUAR")
    readline()
    table = deepcopy(TicTacToe.execute(table, 1, i, j))
end
