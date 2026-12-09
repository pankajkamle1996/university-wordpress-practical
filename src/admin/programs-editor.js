
import { createElement, render, useEffect, useState } from '@wordpress/element';
import { Button, TextControl, TextareaControl, Spinner } from '@wordpress/components';
import { MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import apiFetch from '@wordpress/api-fetch';

import './programs-editor.css';

const META_KEYS = {
    year: '_program_academic_year',
    duration: '_program_duration',
    sections: '_program_content_sections',
};

function ProgramEditor({ postId }) {
    const [year, setYear] = useState('');
    const [duration, setDuration] = useState('');
    const [sections, setSections] = useState([]);
    const [collapsed, setCollapsed] = useState([]);
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [message, setMessage] = useState('');

    useEffect(() => {
        apiFetch({
            path: `/wp/v2/program/${postId}?context=edit`,
        })
            .then((post) => {
                const meta = post.meta || {};

                setYear(meta[META_KEYS.year] || '');
                setDuration(meta[META_KEYS.duration] || '');
                setSections(meta[META_KEYS.sections] || []);
            })
            .catch(() => {
                setMessage('Unable to load program information.');
            })
            .finally(() => setLoading(false));
    }, [postId]);

    const updateSection = (index, key, value) => {
        setSections((current) =>
            current.map((section, i) =>
                i === index ? { ...section, [key]: value } : section
            )
        );
    };

    const addSection = () => {
        setSections((current) => [
            ...current,
            { title: '', description: '', image: 0 },
        ]);
        setCollapsed((current) => [...current, false]);
    };

    const removeSection = (index) => {
        setSections((current) =>
            current.filter((_, i) => i !== index)
        );
        setCollapsed((current) =>
            current.filter((_, i) => i !== index)
        );
    };

    const moveSection = (index, direction) => {
        const target = index + direction;

        if (target < 0 || target >= sections.length) {
            return;
        }

        const updated = [...sections];
        [updated[index], updated[target]] = [
            updated[target],
            updated[index],
        ];

        setSections(updated);

        const updatedCollapsed = [...collapsed];
        [updatedCollapsed[index], updatedCollapsed[target]] = [
            updatedCollapsed[target] || false,
            updatedCollapsed[index] || false,
        ];

        setCollapsed(updatedCollapsed);
    };

    const toggleSection = (index) => {
        setCollapsed((current) =>
            current.map((value, i) => i === index ? !value : value)
        );
    };


    const saveProgram = async () => {
    console.log('Save button clicked');

    setSaving(true);
    setMessage('');

    const data = {
        meta: {
            [META_KEYS.year]: year,
            [META_KEYS.duration]: duration,
            [META_KEYS.sections]: sections,
        },
    };

    console.log('Sending data:', data);

    try {
        const response = await apiFetch({
            path: `/wp/v2/program/${postId}`,
            method: 'POST',
            data,
        });

        console.log('Save response:', response);
        setMessage('Program information saved successfully.');
    } catch (error) {
        console.error('Save error:', error);
        setMessage(
            error.message || 'Unable to save program information.'
        );
    } finally {
        setSaving(false);
    }
};

    if (loading) {
        return <Spinner />;
    }

    return (
        <div className="university-editor">
            <div className="university-editor__header">
                <div>
                    <h2>Program Information</h2>
                    <p>Manage academic details and program content.</p>
                </div>
            </div>

            <div className="university-editor__details">
                <TextControl
                    label="Academic Year"
                    value={year}
                    placeholder="Example: 2025-26"
                    onChange={setYear}
                />

                <TextControl
                    label="Duration"
                    value={duration}
                    placeholder="Example: 3 Years"
                    onChange={setDuration}
                />
            </div>

            <div className="university-editor__section-heading">
                <div>
                    <h3>Content Sections</h3>
                    <p>Add and organize the information about this program.</p>
                </div>

                <Button variant="secondary" onClick={addSection}>
                    + Add Section
                </Button>
            </div>

            {sections.length === 0 && (
                <div className="university-editor__empty">
                    <h4>No content sections yet</h4>
                    <p>Add your first section to get started.</p>
                </div>
            )}

            {sections.map((section, index) => (
                <div className="program-section" key={index}>
                    <div className="program-section__header">
                        <strong>Section {index + 1}</strong>

                        <div className="program-section__actions">
                            <Button
                                variant="tertiary"
                                disabled={index === 0}
                                onClick={() => moveSection(index, -1)}
                            >
                                ↑
                            </Button>

                            <Button
                                variant="tertiary"
                                disabled={index === sections.length - 1}
                                onClick={() => moveSection(index, 1)}
                            >
                                ↓
                            </Button>

                            <Button
                                variant="tertiary"
                                onClick={() => toggleSection(index)}
                            >
                                {collapsed[index] ? 'Expand' : 'Collapse'}
                            </Button>

                            <Button
                                variant="tertiary"
                                isDestructive
                                onClick={() => removeSection(index)}
                            >
                                Remove
                            </Button>
                        </div>
                    </div>

                    {!collapsed[index] && (
                        <div className="program-section__body">
                            <TextControl
                                label="Section Title"
                                value={section.title || ''}
                                onChange={(value) =>
                                    updateSection(index, 'title', value)
                                }
                            />

                            <TextareaControl
                                label="Description"
                                value={section.description || ''}
                                onChange={(value) =>
                                    updateSection(index, 'description', value)
                                }
                                rows={5}
                            />

                            <div className="program-section__image">
                                <MediaUploadCheck>
                                    <MediaUpload
                                        allowedTypes={['image']}
                                        value={section.image || 0}
                                        onSelect={(media) =>
                                            updateSection(
                                                index,
                                                'image',
                                                media.id
                                            )
                                        }
                                        render={({ open }) => (
                                            <Button
                                                variant="secondary"
                                                onClick={open}
                                            >
                                                {section.image
                                                    ? 'Change Image'
                                                    : 'Choose Image'}
                                            </Button>
                                        )}
                                    />
                                </MediaUploadCheck>

                                {section.image > 0 && (
                                    <span>Image selected (ID: {section.image})</span>
                                )}

                                {section.image > 0 && (
                                    <Button
                                        variant="tertiary"
                                        onClick={() =>
                                            updateSection(index, 'image', 0)
                                        }
                                    >
                                        Remove Image
                                    </Button>
                                )}
                            </div>
                        </div>
                    )}
                </div>
            ))}

            {message && (
                <div className="university-editor__message">
                    {message}
                </div>
            )}

            <div className="university-editor__footer">
                <Button
                    variant="primary"
                    onClick={saveProgram}
                    isBusy={saving}
                    disabled={saving}
                >
                    Save Program Information
                </Button>
            </div>
        </div>
    );
}

const root = document.getElementById('university-program-editor');

if (root) {
    const postId = parseInt(root.dataset.postId, 10);

    if (postId > 0) {
        render(<ProgramEditor postId={postId} />, root);
    }
}