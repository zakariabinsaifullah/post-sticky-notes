import { __ } from '@wordpress/i18n';
import { useState } from '@wordpress/element';
import { useSelect, useDispatch } from '@wordpress/data';
import { Icon, trash, chevronDown, chevronUp } from '@wordpress/icons';

const NotesTab = () => {
    const [title, setTitle] = useState('');
    const [description, setDescription] = useState('');
    const [openNoteId, setOpenNoteId] = useState(null);

    const { notes } = useSelect((select) => {
        return {
            notes: select('core/editor').getEditedPostAttribute('meta')?._psmn_notes || [],
        };
    }, []);

    const { editPost } = useDispatch('core/editor');

    const updateNotes = (newNotes) => {
        editPost({ meta: { _psmn_notes: newNotes } });
    };

    const addNote = () => {
        if (!title.trim() || !description.trim()) return;

        const note = {
            id: Date.now().toString(),
            title,
            description,
        };

        updateNotes([...notes, note]);
        setTitle('');
        setDescription('');
    };

    const deleteNote = (e, id) => {
        e.stopPropagation();
        const updatedNotes = notes.filter(n => n.id !== id);
        updateNotes(updatedNotes);
    };

    const toggleNote = (id) => {
        setOpenNoteId(openNoteId === id ? null : id);
    };

    return (
        <div className="psmn-notes-container">
            <div className="psmn-note-form">
                <input
                    type="text"
                    className="psmn-input-field"
                    placeholder={__('Note Title', 'post-sticky-notes')}
                    value={title}
                    onChange={(e) => setTitle(e.target.value)}
                />
                <textarea
                    className="psmn-input-field psmn-textarea"
                    placeholder={__('Note Description', 'post-sticky-notes')}
                    value={description}
                    onChange={(e) => setDescription(e.target.value)}
                />
                <button
                    className="psmn-add-btn"
                    onClick={addNote}
                    style={{ width: '100%', padding: '8px' }}
                >
                    {__('Add Note', 'post-sticky-notes')}
                </button>
            </div>

            <div className="psmn-notes-list">
                {notes && notes.length > 0 ? (
                    notes.map((note) => (
                        <div key={note.id} className="psmn-note-card">
                            <div className="psmn-note-header" onClick={() => toggleNote(note.id)}>
                                <span>{note.title}</span>
                                <div style={{ display: 'flex', alignItems: 'center', gap: '8px' }}>
                                    <button
                                        className="psmn-delete-task"
                                        onClick={(e) => deleteNote(e, note.id)}
                                        style={{ opacity: 1 }}
                                    >
                                        <Icon icon={trash} />
                                    </button>
                                    <Icon icon={openNoteId === note.id ? chevronUp : chevronDown} />
                                </div>
                            </div>
                            {openNoteId === note.id && (
                                <div className="psmn-note-body">
                                    {note.description}
                                </div>
                            )}
                        </div>
                    ))
                ) : (
                    <div style={{ padding: '20px', textAlign: 'center', color: '#999' }}>
                        {__('No notes yet.', 'post-sticky-notes')}
                    </div>
                )}
            </div>
        </div>
    );
};

export default NotesTab;
