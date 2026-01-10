import { __ } from '@wordpress/i18n';
import { useState } from '@wordpress/element';
import { useSelect, useDispatch } from '@wordpress/data';
import { Icon, trash, dragHandle } from '@wordpress/icons';
import { DndContext, closestCenter, KeyboardSensor, PointerSensor, useSensor, useSensors } from '@dnd-kit/core';
import { arrayMove, SortableContext, sortableKeyboardCoordinates, verticalListSortingStrategy, useSortable } from '@dnd-kit/sortable';
import { CSS } from '@dnd-kit/utilities';

const SortableTaskItem = ({ task, toggleTask, deleteTask }) => {
    const { attributes, listeners, setNodeRef, transform, transition, isDragging } = useSortable({ id: task.id });

    const style = {
        transform: CSS.Transform.toString(transform),
        transition,
        opacity: isDragging ? 0.5 : 1,
        zIndex: isDragging ? 9999 : 'auto',
        position: 'relative',
    };

    return (
        <div
            ref={setNodeRef}
            style={style}
            className={`psmn-task-item ${task.completed ? 'completed' : ''}`}
        >
            <div {...attributes} {...listeners} className="psmn-drag-handle" style={{ cursor: 'grab', marginRight: '8px', color: '#ccc', display: 'flex', alignItems: 'center' }}>
                <Icon icon={dragHandle} size={16} />
            </div>
            <input
                type="checkbox"
                className="psmn-task-checkbox"
                checked={task.completed}
                onChange={() => toggleTask(task.id)}
            />
            <span className="psmn-task-text">{task.text}</span>
            <button className="psmn-delete-task" onClick={() => deleteTask(task.id)}>
                <Icon icon={trash} />
            </button>
        </div>
    );
};

const TasksTab = () => {
    const [newTask, setNewTask] = useState('');

    const { tasks } = useSelect((select) => {
        return {
            tasks: select('core/editor').getEditedPostAttribute('meta')?._psmn_tasks || [],
        };
    }, []);

    const { editPost } = useDispatch('core/editor');

    const updateTasks = (newTasks) => {
        editPost({ meta: { _psmn_tasks: newTasks } });
    };

    const addTask = () => {
        if (!newTask.trim()) return;
        const task = { id: Date.now().toString(), text: newTask, completed: false };
        updateTasks([...tasks, task]);
        setNewTask('');
    };

    const toggleTask = (id) => {
        const updatedTasks = tasks.map(t => t.id === id ? { ...t, completed: !t.completed } : t);
        updateTasks(updatedTasks);
    };

    const deleteTask = (id) => {
        updateTasks(tasks.filter(t => t.id !== id));
    };

    const handleDragEnd = (event) => {
        const { active, over } = event;
        if (active.id !== over.id) {
            const oldIndex = tasks.findIndex((t) => t.id === active.id);
            const newIndex = tasks.findIndex((t) => t.id === over.id);
            updateTasks(arrayMove(tasks, oldIndex, newIndex));
        }
    };

    const sensors = useSensors(
        useSensor(PointerSensor),
        useSensor(KeyboardSensor, { coordinateGetter: sortableKeyboardCoordinates })
    );

    return (
        <div className="psmn-tasks-container">
            <div className="psmn-input-group">
                <input
                    type="text"
                    className="psmn-input-field"
                    placeholder={__('Add a new task...', 'post-sticky-notes')}
                    value={newTask}
                    onChange={(e) => setNewTask(e.target.value)}
                    onKeyDown={(e) => e.key === 'Enter' && addTask()}
                />
                <button className="psmn-add-btn" onClick={addTask}>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor"><path d="M11 11V5h2v6h6v2h-6v6h-2v-6H5v-2z"></path></svg>
                </button>
            </div>

            <div className="psmn-tasks-list">
                {tasks && tasks.length > 0 ? (
                    <DndContext
                        sensors={sensors}
                        collisionDetection={closestCenter}
                        onDragEnd={handleDragEnd}
                    >
                        <SortableContext
                            items={tasks.map(t => t.id)}
                            strategy={verticalListSortingStrategy}
                        >
                            {tasks.map((task) => (
                                <SortableTaskItem
                                    key={task.id}
                                    task={task}
                                    toggleTask={toggleTask}
                                    deleteTask={deleteTask}
                                />
                            ))}
                        </SortableContext>
                    </DndContext>
                ) : (
                    <div style={{ padding: '20px', textAlign: 'center', color: '#999' }}>
                        {__('No tasks yet.', 'post-sticky-notes')}
                    </div>
                )}
            </div>
        </div>
    );
};

export default TasksTab;
