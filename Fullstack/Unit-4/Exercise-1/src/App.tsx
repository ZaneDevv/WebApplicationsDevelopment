import { useState } from 'react';
import './App.css'

function App()
{
    let counter = useState(0);

    return (
        <>
            <p>{counter}</p>
        </>
    )
}

export default App
