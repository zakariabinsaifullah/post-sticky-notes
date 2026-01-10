import { __ } from '@wordpress/i18n';
import { PluginSidebar } from '@wordpress/editor';
import { useState } from '@wordpress/element';
import TasksTab from './TasksTab';
import NotesTab from './NotesTab';

const Sidebar = () => {
    const [activeTab, setActiveTab] = useState('tasks');

    return (
        <PluginSidebar
            name="post-sticky-notes-sidebar"
            title={__('Sticky Notes', 'post-sticky-notes')}
            icon="sticky"
        >
            <div className="psmn-sidebar-content">
                <div className="psmn-tab-nav">
                    <button
                        className={`psmn-tab-btn ${activeTab === 'tasks' ? 'active' : ''}`}
                        onClick={() => setActiveTab('tasks')}
                    >
                        {__('Tasks', 'post-sticky-notes')}
                    </button>
                    <button
                        className={`psmn-tab-btn ${activeTab === 'notes' ? 'active' : ''}`}
                        onClick={() => setActiveTab('notes')}
                    >
                        {__('Notes', 'post-sticky-notes')}
                    </button>
                </div>

                {activeTab === 'tasks' ? <TasksTab /> : <NotesTab />}
            </div>
        </PluginSidebar>
    );
};

export default Sidebar;
