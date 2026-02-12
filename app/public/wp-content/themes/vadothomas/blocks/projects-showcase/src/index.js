import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, TextControl, RangeControl } from '@wordpress/components';
import { useEffect, useState, createRoot } from '@wordpress/element';
import { motion, AnimatePresence } from 'framer-motion';

import './style.scss';
import './editor.scss';

const fetchProjects = async (postType, postsToShow, signal) => {
	const url = new URL(`${window.location.origin}/wp-json/wp/v2/${postType}`);
	url.searchParams.set('per_page', postsToShow);
	url.searchParams.set('_embed', '1');
	const res = await fetch(url.toString(), { signal });
	if (!res.ok) throw new Error(`Request failed: ${res.status}`);
	return res.json();
};

const getFeaturedImageUrl = (post) => {
	const embedded = post?._embedded;
	const media = embedded?.['wp:featuredmedia']?.[0];
	return media?.source_url || null;
};

/**
 * Vue partagée éditeur + front : ruban de cartes avec Framer Motion.
 */
function ProjectsShowcaseView({ postType, postsToShow }) {
	const [projects, setProjects] = useState([]);
	const [loading, setLoading] = useState(true);
	const [error, setError] = useState(null);
	const [hoveredId, setHoveredId] = useState(null);

	useEffect(() => {
		const ctrl = new AbortController();
		setLoading(true);
		setError(null);
		fetchProjects(postType, postsToShow, ctrl.signal)
			.then((data) => {
				setProjects(data);
				setLoading(false);
			})
			.catch((err) => {
				if (err.name !== 'AbortError') {
					setError(err.message);
					setLoading(false);
				}
			});
		return () => ctrl.abort();
	}, [postType, postsToShow]);

	const total = projects.length || 1;

	return (
		<div className="vadothomas-projects-showcase">
			{loading && <p>{__('Chargement des projets…', 'vadothomas')}</p>}
			{error && <p className="vadothomas-ps-error">{error}</p>}
			{!loading && !error && projects.length === 0 && (
				<p>{__('Aucun projet trouvé.', 'vadothomas')}</p>
			)}
			{!loading && !error && projects.length > 0 && (
				<div className="vadothomas-ps-ribbon" aria-label={__('Projets', 'vadothomas')}>
					<AnimatePresence initial={false}>
						{projects.map((project) => {
							const isHovered = hoveredId === project.id;
							const imgUrl = getFeaturedImageUrl(project);
							const flexGrow = isHovered ? 5 : 1;
							const minWidth = isHovered ? '50%' : `${50 / (total - 1 || 1)}%`;
							const overlayBg = imgUrl
								? `linear-gradient(180deg, rgba(128, 172, 108, 0.00) 0.1%, rgba(46, 60, 39, 0.94) 99.9%), url(${imgUrl}) lightgray 50% / cover no-repeat`
								: 'linear-gradient(180deg, rgba(128, 172, 108, 0.00) 0.1%, rgba(46, 60, 39, 0.94) 99.9%), #888';
							const cardBg = imgUrl ? `url(${imgUrl}) center center / cover no-repeat` : '#888';

							return (
								<motion.a
									key={project.id}
									href={project.link}
									className="vadothomas-ps-card"
									style={{ background: cardBg }}
									onMouseEnter={() => setHoveredId(project.id)}
									onMouseLeave={() => setHoveredId(null)}
									onFocus={() => setHoveredId(project.id)}
									onBlur={() => setHoveredId(null)}
									initial={false}
									animate={{
										flexGrow,
										minWidth,
										filter: isHovered ? 'saturate(1)' : 'saturate(0.1)',
									}}
									transition={{ duration: 0.5, ease: 'easeInOut' }}
								>
									<motion.div
										className="vadothomas-ps-card__overlay"
										initial={{ opacity: 0 }}
										animate={{ opacity: isHovered ? 1 : 0 }}
										transition={{ duration: 0.4, ease: 'easeInOut' }}
										style={{ background: overlayBg }}
									>
										<div className="vadothomas-ps-card__title-wrap">
											<span
												className="vadothomas-ps-card__title"
												dangerouslySetInnerHTML={{ __html: project.title?.rendered || '' }}
											/>
										</div>
									</motion.div>
								</motion.a>
							);
						})}
					</AnimatePresence>
				</div>
			)}
		</div>
	);
}

function ProjectsShowcaseEdit({ attributes, setAttributes }) {
	const { postType, postsToShow } = attributes;
	const blockProps = useBlockProps();

	return (
		<>
			<InspectorControls>
				<PanelBody title={__('Paramètres', 'vadothomas')} initialOpen={true}>
					<TextControl
						label={__('Slug du type de contenu', 'vadothomas')}
						value={postType}
						onChange={(v) => setAttributes({ postType: v || 'projet' })}
					/>
					<RangeControl
						label={__('Nombre de projets', 'vadothomas')}
						value={postsToShow}
						min={1}
						max={10}
						onChange={(v) => setAttributes({ postsToShow: v })}
					/>
				</PanelBody>
			</InspectorControls>
			<div {...blockProps}>
				<ProjectsShowcaseView postType={postType} postsToShow={postsToShow} />
			</div>
		</>
	);
}

registerBlockType('vadothomas/projects-showcase', {
	apiVersion: 2,
	edit: ProjectsShowcaseEdit,
	save: () => null,
});

// Hydratation front : conteneur rendu par le render_callback PHP
if (typeof window !== 'undefined') {
	window.addEventListener('DOMContentLoaded', () => {
		if (document.body.classList.contains('wp-admin')) return;
		const nodes = document.querySelectorAll('.wp-block-vadothomas-projects-showcase');
		nodes.forEach((el) => {
			const postType = el.dataset.postType || 'projet';
			const postsToShow = parseInt(el.dataset.postsToShow || '4', 10);
			try {
				const root = createRoot(el);
				root.render(
					<ProjectsShowcaseView postType={postType} postsToShow={postsToShow} />
				);
			} catch (e) {
				// createRoot indisponible (WP ancien) : ne rien faire
			}
		});
	});
}
