import { useForm } from '@inertiajs/react';

export default function Index({ tasks }) {
    const { data, setData, post, reset } = useForm({
        title: '',
    });

    console.log(useForm);

    function submit(e) {
        e.preventDefault();
        post('/tasks', {
            onSuccess: () => reset(),
        });
    }

    return (
        <div style={{ padding: 20 }}>
            <h1>Task Manager</h1>

            <form onSubmit={submit}>
                <input
                    value={data.title}
                    onChange={e => setData('title', e.target.value)}
                    placeholder="New task"
                />
                <button type="submit">Add</button>
            </form>

            <ul>
                {tasks.map(task => (
                    <li key={task.id}>{task.title}</li>
                ))}
            </ul>
        </div>
    );
}
