module TicTacToe


    export state, execute, play, endGame

    mutable struct State
        x::Int
        y::Int
        over::Int
    end


    function play(state, xy, player)
        if (state[xy[1]][xy[2]].over == 0)
            table = deepcopy(state)
            table[xy[1]][xy[2]].over = player 
            return table
        end
        return "ERRO"
    end

    function endGame(state)
        if (state[1][1].over == state[2][2].over && state[2][2].over == state[3][3].over && state[3][3].over != 0) return state[3][3].over end
        if (state[1][3].over == state[2][2].over && state[2][2].over == state[3][1].over && state[3][1].over != 0) return state[3][1].over end
        for z = 1:3 
            if (state[z][1].over == state[z][2].over && state[z][2].over == state[z][3].over && state[z][3].over != 0) return state[z][3].over end
            if (state[1][z].over == state[2][z].over && state[2][z].over == state[3][z].over && state[3][z].over != 0) return state[3][z].over end
        end
        for z = 1:3 
            if any(i.over == 0 for i in state[z]) return false end
        end
        return 0
    end

    function minGame(state, xy, k)
        list_xy = deepcopy(xy)
        new_state = deepcopy(TicTacToe.play(state, list_xy[end], 1))
        result = TicTacToe.endGame(new_state)
        if (result !== false)
            return [result, k, list_xy, "min_game"] 
        end

        kz = k + 1
        score = [1, 11]
        so_se_ganhar = false
        for ix = 1:3
            for iy = 1:3
                if new_state[ix][iy].over == 0
                    new_list = deepcopy(list_xy)
                    push!(new_list, [ix, iy])
                    play_state_minus1 = deepcopy(TicTacToe.play(new_state, [ix, iy], -1))

                    

                    if TicTacToe.endGame(play_state_minus1) === -1
                        return [-1, kz, new_list, "min_game"]
                    end

                    if so_se_ganhar
                        continue
                    end

                    play_state1 = deepcopy(TicTacToe.play(new_state, [ix, iy], 1))
                    if TicTacToe.endGame(play_state1) === 1
                        max_game = TicTacToe.maxGame(new_state, new_list, kz)
                        # println("AAA:: ", max_game)
                        score = deepcopy(max_game)
                        so_se_ganhar = true
                        continue
                    end

                    

                    max_game = TicTacToe.maxGame(new_state, new_list, kz)
                    # println("AAA:: ", max_game)
                    if max_game[1] <= score[1]
                        score = deepcopy(max_game)
                    end
                end       
            end
        end
        return score
    end

    function maxGame(state, xy, k)
        list_xy = deepcopy(xy)
        new_state = deepcopy(TicTacToe.play(state, list_xy[end], -1))
        result = TicTacToe.endGame(new_state)
        if (result !== false) 
            return  [result, k, list_xy, "max_game"] 
        end
        
        kz = k + 1
        score = [-1, 11]
        so_se_ganhar = false
        for ix = 1:3
            for iy = 1:3
                if new_state[ix][iy].over == 0
                    new_list = deepcopy(list_xy)
                    push!(new_list, [ix, iy])

                    

                    play_state_1 = deepcopy(TicTacToe.play(new_state, [ix, iy], 1))
                    
                    if TicTacToe.endGame(play_state_1) === 1
                        return [1, kz, new_list, "max_game"]
                    end

                    if so_se_ganhar
                        continue
                    end
                    
                    play_state_minus1 = deepcopy(TicTacToe.play(new_state, [ix, iy], -1))

                    if TicTacToe.endGame(play_state_minus1) === -1
                        min_game = TicTacToe.minGame(new_state, new_list, kz)
                        # println("AAA:: ", min_game)
                        score = deepcopy(min_game)
                        so_se_ganhar = true
                        continue
                    end


                    min_game = TicTacToe.minGame(new_state, new_list, kz)

                    # if (list_xy == [[3, 3], [1, 1], [3, 1], [3, 2]] && ix == 1 && iy == 3)
                    #     println("daz Cumbrexu0")
                    #     println(min_game)
                    # end
                    # println("AAA:: ", min_game)
                    if min_game[1] >= score[1]
                        score = deepcopy(min_game)
                    end
                    
                end       
            end
        end
        return score
    end


    function execute(state, k, x, y)

        over = 1
        min_k = 11
        zx, zy = 1, 1
        for ix = 1:3
            for iy = 1:3
                if (state[ix][iy].over == 0)
                    
                    play_state_minus1 = deepcopy(TicTacToe.play(state, [ix, iy], -1))
                    if TicTacToe.endGame(play_state_minus1) === -1
                        return play_state_minus1
                    end
                    play_state1 = deepcopy(TicTacToe.play(state, [ix, iy], 1))
                    if TicTacToe.endGame(play_state1) === 1
                        return play_state_minus1
                    end

                    state_made = deepcopy(state)
                    max_game = TicTacToe.maxGame(state_made, [[x, y], [ix, iy]], k)
                    
                    println(max_game)
                    #  || (max_game[2] < min_k && max_game[1] == over) 
                    if max_game[1] < over
                        over = max_game[1]
                        min_k = max_game[2]
                        zx, zy = ix, iy
                    end
                end
            end
        end
        println(zx, " w ", zy)
        return deepcopy(TicTacToe.play(state, [zx, zy], -1))
    end
end
