const $cr = (n) => document.createElement(n)
const $cl = (n) => document.getElementsByClassName(n)
const $id = (n) => document.getElementById(n)

const table = $id('table')
const reiniciar = $id('Reiniciar')
const player = $id('player')
const bot = $id('bot')

async function restart()
{
    const blocks = $cl('block')

    for (let block of blocks)
    {
        block.innerText = ''
        block.style.pointerEvents = 'auto'
    }

    const restart_response = await fetch('../api/restart.php')
    const restart_data = await restart_response.json()
    console.log(restart_data)

    if (!restart_data['Exception'])
    {
        for (let block of blocks)
        {
            block.style.pointerEvents = 'none'
        }
    }
    console.log(restart_data)

    const fakebody = new FormData()

    fakebody.set('fakebody', '0')

    const response_execute = await fetch(
        '../api/execute.php', 
        {
            method: 'POST',
            body: fakebody,
        }
    );

    const data_execute = await response_execute.json();
    console.log(data_execute)
    if (!data_execute['Exception'])
    {
        for (let i = 0; i <= 2; i++)
        {
            for (let j = 0; j <= 2; j++)
            {   
                if (data_execute['Table'][i][j]['value'] == -1)
                {
                    for (let kP of blocks)
                    {
                        beO = 0

                        for (let kCl of kP.classList)
                        {

                            if (kCl[0] == 'i' && kCl[1] == i)
                            {
                                beO++
                            }

                            if (kCl[0] == 'j' && kCl[1] == j)
                            {
                                beO++
                            }
                        }

                        if (beO == 2)
                        {
                            kP.innerText = 'O'
                        }
                    }
                }


                if (data_execute['Table'][i][j]['value'] == 0)
                {
                    for (let kP of blocks)
                    {
                        beO = 0

                        for (let kCl of kP.classList)
                        {

                            if (kCl[0] == 'i' && kCl[1] == i)
                            {
                                beO++
                            }

                            if (kCl[0] == 'j' && kCl[1] == j)
                            {
                                beO++
                            }
                        }

                        if (beO == 2)
                        {
                            kP.style.pointerEvents = 'auto'
                        }
                    }
                }   
            }
        }
    }
    console.log(data_execute)
    
}

async function buttonResponse()
{
    const playable = Array.from($cl('playable'))

    for (const [i, p] of playable.entries()) 
    {
        p.style.pointerEvents = 'auto'
        p.addEventListener(
            'click', async () => 
            {
                p.innerText = 'X';
                iz = 0
                jz = 0

                for (let all of playable)
                {
                    all.style.pointerEvents = 'none'
                }

                for (let c of p.classList)
                {
                    if (c[0] === 'i')
                    {
                        iz = parseInt(c[1])
                    }

                    if (c[0] === 'j')
                    {
                        jz = parseInt(c[1])
                    }
                }

                body = new FormData()

                body.set('iz', iz)
                body.set('jz', jz)

                const response = await fetch(
                    '../api/execute.php', 
                    {
                        method: 'POST',
                        body
                    }
                )

                const data = await response.json()

                for (let i = 0; i <= 2; i++)
                {
                    for (let j = 0; j <= 2; j++)
                    {   
                        if (data['Table'][i][j]['value'] == -1)
                        {
                            for (let kP of playable)
                            {
                                beO = 0

                                for (let kCl of kP.classList)
                                {

                                    if (kCl[0] == 'i' && kCl[1] == i)
                                    {
                                        beO++
                                    }

                                    if (kCl[0] == 'j' && kCl[1] == j)
                                    {
                                        beO++
                                    }
                                }

                                if (beO == 2)
                                {
                                    kP.innerText = 'O'
                                }
                            }
                        }

                        if (data['EndGame'] == 'NO GAME OVER')
                        {
                            if (data['Table'][i][j]['value'] == 0)
                            {
                                for (let kP of playable)
                                {
                                    beO = 0

                                    for (let kCl of kP.classList)
                                    {

                                        if (kCl[0] == 'i' && kCl[1] == i)
                                        {
                                            beO++
                                        }

                                        if (kCl[0] == 'j' && kCl[1] == j)
                                        {
                                            beO++
                                        }
                                    }

                                    if (beO == 2)
                                    {
                                        kP.style.pointerEvents = 'auto'
                                    }
                                }
                            }
                        }
   
                    }
                }

                player.innerText = data['1Points']
                bot.innerText = data['-1Points']
            }
        )
    }
}

async function start() 
{

    const response = await fetch('../api/start.php')
    const data = await response.json()

    console.log(data)

    for (let i = 0; i <= 2; i++) 
    {
        const row = $cr('div')
        row.classList = 'row'
        table.appendChild(row)

        for (let j = 0; j <= 2; j++) 
        {
            const block = $cr('div')
            block.classList = `i${i} j${j} block playable`
            row.appendChild(block)
        }
    }
    

    await buttonResponse()

    reiniciar.addEventListener(
        'click', async () => 
        {
            await restart()
        }
    )
}



start()


