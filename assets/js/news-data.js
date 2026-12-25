/**
 * Fast News Live Preview — sample newsroom content.
 *
 * All articles, people, quotes and figures below are FICTIONAL and exist only
 * to demonstrate the Fast News WordPress theme layout with New York–style
 * local news coverage. Edit this file to change the demo content.
 */
window.FN_NEWS = {
	site: {
		name: 'Fast News',
		tagline: 'New York City News'
	},

	/* Sections. `parent` groups child sections under a top-level nav item;
	   optional `nav` is a shorter label used in the header menu. */
	sections: {
		ny:        { name: 'N.Y. Region', nav: 'N.Y.' },
		transit:   { name: 'Transit', parent: 'ny' },
		weather:   { name: 'Weather', parent: 'ny' },
		climate:   { name: 'Climate & Environment', parent: 'ny' },
		politics:  { name: 'Politics' },
		business:  { name: 'Business' },
		arts:      { name: 'Arts & Theater', nav: 'Arts' },
		sports:    { name: 'Sports' },
		food:      { name: 'Food' }
	},

	authors: {
		'maya-okafor': {
			name: 'Maya Okafor',
			bio: 'Maya Okafor covers transit and infrastructure for the Metro desk, riding every subway line at least once a year.'
		},
		'daniel-reyes': {
			name: 'Daniel Reyes',
			bio: 'Daniel Reyes is City Hall bureau chief, covering the City Council, housing policy and the five-borough budget.'
		},
		'priya-shah': {
			name: 'Priya Shah',
			bio: 'Priya Shah reports on Wall Street, markets and the New York economy from the Financial District newsroom.'
		},
		'tom-castellano': {
			name: 'Tom Castellano',
			bio: 'Tom Castellano is the Metro desk\u2019s weather and climate reporter and a lifelong Staten Island resident.'
		},
		'elena-park': {
			name: 'Elena Park',
			bio: 'Elena Park writes about Broadway, museums and the performing arts across the city.'
		},
		'marcus-bell': {
			name: 'Marcus Bell',
			bio: 'Marcus Bell covers the Knicks, the Nets and New York\u2019s college basketball scene.'
		},
		'sofia-greenberg': {
			name: 'Sofia Greenberg',
			bio: 'Sofia Greenberg is a food reporter who has eaten her way through all 51 City Council districts.'
		}
	},

	articles: [
		{
			slug: 'rockefeller-tree-lighting-record-crowds',
			section: 'ny',
			featured: true,
			title: 'Rockefeller Center Tree Lighting Draws Record Crowds Despite a Bitter Cold Snap',
			excerpt: 'More than 125,000 people packed Midtown on Wednesday night as the 80-foot Norway spruce lit up, kicking off a holiday season that city officials expect to be the busiest since 2019.',
			author: 'maya-okafor',
			date: '2026-12-05',
			image: 'assets/images/news/holiday-tree.webp',
			alt: 'Crowds holding up phones as the Rockefeller Center Christmas tree is lit above the skating rink',
			caption: 'Spectators crowded the plaza and surrounding avenues as the tree was lit on Wednesday night. (Illustration for demo purposes.)',
			tags: ['Holidays', 'Midtown', 'Tourism'],
			body: [
				'<p>Bundled in parkas and wool hats, tens of thousands of New Yorkers and visitors filled the streets around Rockefeller Plaza on Wednesday night, cheering as more than 50,000 multicolored lights flickered to life on this year\u2019s 80-foot Norway spruce.</p>',
				'<p>Police estimated that roughly 125,000 people passed through the pedestrian pens set up along Fifth and Sixth Avenues between 48th and 51st Streets \u2014 a record for the event, even as temperatures hovered near 24 degrees and wind chills dipped into the teens.</p>',
				'<blockquote><p>We drove down from Albany at five in the morning to get a spot. My kids couldn\u2019t feel their toes, but the second it lit up, nobody cared.</p><cite>Renee Alvarado, visiting with her family</cite></blockquote>',
				'<h3>A boost for Midtown businesses</h3>',
				'<p>The tree, which traveled about 200 miles on a flatbed truck from a family farm in upstate New York, will remain lit daily from 5 a.m. to midnight through mid-January. On Christmas Day it will stay illuminated for 24 hours.</p>',
				'<p>The city\u2019s tourism office projects that holiday visitors will spend more than $3 billion in the five boroughs this season. Restaurants and retailers along Fifth Avenue said Wednesday\u2019s crowds were already noticeable at the register.</p>',
				'<p>Transit officials urged visitors to take the subway rather than drive. The B, D, F and M trains stop at 47th\u201350th Streets\u2013Rockefeller Center, and the 6 train at 51st Street is a short walk away. Several surrounding blocks will be closed to vehicle traffic on weekend evenings through New Year\u2019s Day.</p>'
			].join('')
		},
		{
			slug: 'mta-overnight-express-7-line',
			section: 'transit',
			featured: true,
			title: 'MTA Adds Overnight Express Service on the 7 Line as Holiday Ridership Surges',
			excerpt: 'Starting Monday, express trains will run until 2 a.m. between Flushing and Hudson Yards, cutting late-night commutes for tens of thousands of Queens riders by up to 12 minutes.',
			author: 'maya-okafor',
			date: '2026-12-04',
			image: 'assets/images/news/subway.webp',
			alt: 'Commuters in winter coats waiting on an elevated subway platform as a train pulls in at night',
			caption: 'Riders on an elevated platform in Queens. The 7 line carries more than 400,000 riders on a typical weekday. (Illustration for demo purposes.)',
			tags: ['MTA', 'Subway', 'Queens'],
			body: [
				'<p>Late-night riders on the 7 line will soon spend less time waiting on chilly elevated platforms. The Metropolitan Transportation Authority said on Thursday that it would extend express service on the line until 2 a.m. starting Monday, a pilot program that will run at least through the end of March.</p>',
				'<p>Until now, express trains on the 7 stopped running shortly after 10 p.m., leaving late-shift workers \u2014 many of them restaurant, hospital and airport employees \u2014 to ride local trains that stop at every station between Flushing and Manhattan.</p>',
				'<h3>Why now</h3>',
				'<p>Weekday ridership on the line has climbed back to roughly 92 percent of pre-pandemic levels, according to agency figures, with the fastest growth after 9 p.m. Officials said the extended service would cut late-night trips between Main Street and Hudson Yards by as much as 12 minutes.</p>',
				'<blockquote><p>Our riders don\u2019t stop working at 10 o\u2019clock, so our service shouldn\u2019t either. This is a direct response to what we\u2019re seeing in the data and hearing on the platforms.</p><cite>Janet Liu, MTA spokeswoman (fictional)</cite></blockquote>',
				'<p>Transit advocates welcomed the change but said it should be made permanent and expanded to other lines. \u201cA two-a.m. express is great news for Corona and Jackson Heights,\u201d said a spokesman for a riders\u2019 coalition. \u201cNow do the same for the A and the 4.\u201d</p>',
				'<p>The agency said it would monitor crowding and on-time performance during the pilot. Riders can check real-time arrival information on the MTA\u2019s app and on countdown clocks in stations.</p>'
			].join('')
		},
		{
			slug: 'council-approves-bronx-affordable-housing-plan',
			section: 'politics',
			featured: true,
			title: 'City Council Approves $2.4 Billion Plan to Build 12,000 Affordable Homes in the Bronx',
			excerpt: 'The 44-to-6 vote clears the way for the largest rezoning in the borough in a generation, with new apartments, a public school and a waterfront park along the Harlem River.',
			author: 'daniel-reyes',
			date: '2026-12-03',
			image: 'assets/images/news/housing.webp',
			alt: 'Cranes rising above a new mid-rise apartment building under construction next to older Bronx brick buildings',
			caption: 'Construction on an affordable housing development in the South Bronx. (Illustration for demo purposes.)',
			tags: ['Housing', 'City Council', 'Bronx'],
			body: [
				'<p>The New York City Council on Wednesday approved a sweeping plan to rezone 46 blocks along the Harlem River in the Bronx, paving the way for about 12,000 new homes \u2014 roughly two-thirds of them set aside as permanently affordable.</p>',
				'<p>The plan, approved 44 to 6 after more than a year of negotiations, includes $2.4 billion in city funding for housing subsidies, sewer upgrades, a new 900-seat public school and a two-acre waterfront park.</p>',
				'<h3>What the plan includes</h3>',
				'<ul><li>About 8,000 apartments reserved for households earning between 30 and 80 percent of the area median income.</li><li>Anti-displacement legal services for existing tenants in the rezoned area.</li><li>Local hiring targets for construction jobs.</li><li>A new public library branch and community health clinic.</li></ul>',
				'<blockquote><p>For years, families in this district have been told to wait. Today we\u2019re telling them their kids will be able to afford to stay in the neighborhood they grew up in.</p><cite>Council Member Rosa Delgado (fictional)</cite></blockquote>',
				'<p>Critics, including several local tenant groups, argued that the income thresholds were still too high for many current residents and warned that market-rate towers could accelerate rising rents nearby. The six council members who voted no cited those concerns.</p>',
				'<p>The first buildings are expected to break ground in late 2027, with the initial apartments available through the city\u2019s housing lottery by 2030.</p>'
			].join('')
		},
		{
			slug: 'wall-street-record-week-tech-rally',
			section: 'business',
			title: 'Wall Street Closes Out a Record Week as a Late Tech Rally Lifts the Nasdaq',
			excerpt: 'All three major indexes finished at all-time highs on Friday, as cooling inflation data and strong holiday retail forecasts pushed investors back into chipmakers and cloud stocks.',
			author: 'priya-shah',
			date: '2026-12-04',
			image: 'assets/images/news/wallstreet.webp',
			alt: 'Office workers with briefcases walking past columned stone buildings in the Financial District',
			caption: 'The Financial District in Lower Manhattan on Friday morning. (Illustration for demo purposes.)',
			tags: ['Markets', 'Stocks', 'Economy'],
			body: [
				'<p>Stocks surged to fresh records on Friday, capping the best week for Wall Street since the spring as investors cheered new data suggesting inflation is cooling faster than economists had expected.</p>',
				'<p>The rally was led by technology shares, which had lagged the broader market for much of November. Chipmakers and cloud-computing companies posted their strongest single-day gains in two months.</p>',
				'<h3>The week in numbers</h3>',
				'<table><thead><tr><th>Index</th><th>Friday close</th><th>Weekly change</th></tr></thead><tbody><tr><td>S&amp;P 500</td><td>7,412.38</td><td>+2.6%</td></tr><tr><td>Dow Jones Industrial Average</td><td>51,208.15</td><td>+1.9%</td></tr><tr><td>Nasdaq Composite</td><td>24,036.72</td><td>+3.4%</td></tr></tbody></table>',
				'<p><em>Figures are fictional and for demonstration only.</em></p>',
				'<blockquote><p>The market is finally pricing in a soft landing. The question for 2027 is whether earnings can keep up with these valuations.</p><cite>Alicia Moreno, chief strategist at a Midtown investment firm (fictional)</cite></blockquote>',
				'<p>Retail stocks also climbed after a trade group raised its forecast for holiday spending, citing strong online sales over Thanksgiving weekend. Shares of several department store chains with flagship locations in Manhattan rose more than 4 percent.</p>',
				'<p>Bond yields edged lower, and oil prices were roughly flat. Markets will be closely watching next week\u2019s Federal Reserve meeting for signals about interest rates in the new year.</p>'
			].join('')
		},
		{
			slug: 'first-snow-five-boroughs-weekend',
			section: 'weather',
			title: 'First Snow of the Season Could Blanket the Five Boroughs This Weekend',
			excerpt: 'Forecasters expect two to four inches in the city by Sunday morning, with higher totals in the northern suburbs. The Sanitation Department says 700 salt spreaders are ready to roll.',
			author: 'tom-castellano',
			date: '2026-12-03',
			image: 'assets/images/news/snow-park.webp',
			alt: 'People walking along a snow-covered path lined with lampposts and benches in Central Park',
			caption: 'A snowy path in Central Park. Forecasters say this weekend\u2019s storm could bring the season\u2019s first measurable snowfall. (Illustration for demo purposes.)',
			tags: ['Snow', 'Forecast', 'Winter'],
			body: [
				'<p>New Yorkers may wake up to a white city on Sunday. The National Weather Service said a coastal storm moving up the Eastern Seaboard could drop two to four inches of snow across the five boroughs between Saturday night and Sunday morning.</p>',
				'<p>Totals could reach six inches or more in parts of Westchester, Rockland and northern New Jersey, where colder air is expected to arrive earlier. Long Island\u2019s South Shore may see a wintry mix before temperatures drop.</p>',
				'<h3>How the city is preparing</h3>',
				'<p>The Department of Sanitation said it had about 700 salt spreaders and more than 2,000 plows ready to deploy, and that crews would begin pre-treating bridges and major highways on Saturday afternoon.</p>',
				'<ul><li>Alternate-side parking rules may be suspended on Monday; check the city\u2019s 311 website before moving your car.</li><li>Property owners must clear sidewalks within four hours after snow stops falling.</li><li>Above-ground subway lines may run with delays; allow extra travel time.</li></ul>',
				'<blockquote><p>It\u2019s the first real test of the season. The timing \u2014 overnight on a weekend \u2014 is about as good as we could ask for.</p><cite>Kevin O\u2019Brien, Sanitation Department deputy commissioner (fictional)</cite></blockquote>',
				'<p>Central Park has not recorded measurable snow in December since 2020. Sunday\u2019s forecast high is 34 degrees, so whatever falls may not last long.</p>'
			].join('')
		},
		{
			slug: 'broadway-best-thanksgiving-box-office',
			section: 'arts',
			title: 'Broadway Posts Its Best Thanksgiving Week at the Box Office Since 2019',
			excerpt: 'Thirty-four shows grossed a combined $58 million over the holiday week, as tourists returned to Times Square and two new musicals sold out every performance.',
			author: 'elena-park',
			date: '2026-12-02',
			image: 'assets/images/news/broadway.webp',
			alt: 'A crowd lined up beneath a glowing theater marquee in Times Square at dusk',
			caption: 'Theatergoers lined up outside a Broadway house on Saturday evening. (Illustration for demo purposes.)',
			tags: ['Broadway', 'Theater', 'Times Square'],
			body: [
				'<p>Broadway had its strongest Thanksgiving week in seven years, according to figures released Tuesday by a theater industry trade group. The 34 shows running during the holiday week grossed a combined $58 million and drew more than 330,000 theatergoers.</p>',
				'<p>Attendance averaged 96 percent of capacity, and several long-running hits added extra matinees to keep up with demand from holiday visitors.</p>',
				'<h3>Top grossers of the week</h3>',
				'<table><thead><tr><th>Show</th><th>Gross</th><th>Capacity</th></tr></thead><tbody><tr><td>The Last Ferry Home</td><td>$3.9M</td><td>102%</td></tr><tr><td>Neon Avenue</td><td>$3.4M</td><td>101%</td></tr><tr><td>Lights of Delancey</td><td>$2.8M</td><td>99%</td></tr></tbody></table>',
				'<p><em>Show titles and figures are fictional and for demonstration only.</em></p>',
				'<blockquote><p>You could feel it on 44th Street \u2014 the lines, the energy, the out-of-town accents. This is what Broadway is supposed to feel like in late November.</p><cite>Harold Kim, theater producer (fictional)</cite></blockquote>',
				'<p>Industry analysts cautioned that January and February are historically the slowest months for ticket sales, and several productions have already announced closing dates for early in the new year.</p>'
			].join('')
		},
		{
			slug: 'knicks-rally-garden-nine-straight',
			section: 'sports',
			title: 'Knicks Rally Late at the Garden to Extend Their Home Winning Streak to Nine',
			excerpt: 'Down 14 in the third quarter, New York closed on a 22-6 run powered by its bench and suffocating defense, sending a sellout crowd home happy on a cold Tuesday night.',
			author: 'marcus-bell',
			date: '2026-12-02',
			image: 'assets/images/news/basketball.webp',
			alt: 'A player in an orange and blue uniform rising for a layup in front of a cheering arena crowd',
			caption: 'A late layup brought the crowd to its feet during Tuesday\u2019s fourth-quarter comeback. (Illustration for demo purposes.)',
			tags: ['Knicks', 'NBA', 'Madison Square Garden'],
			body: [
				'<p>For three quarters on Tuesday night, it looked as if the Knicks\u2019 home winning streak was finally going to end. Then the second unit took over.</p>',
				'<p>Trailing by 14 points with four minutes left in the third quarter, New York held its opponent to just six points over the next nine minutes, closing on a 22-6 run to win 108-101 and extend its unbeaten streak at Madison Square Garden to nine games.</p>',
				'<h3>Defense first</h3>',
				'<p>The Knicks forced eight turnovers in the fourth quarter alone and outrebounded their opponent 14-5 over the final 12 minutes. The bench outscored the starters 31-19 in the second half.</p>',
				'<blockquote><p>That\u2019s the identity. When shots aren\u2019t falling, we guard. Our guys off the bench came in and changed the whole game.</p><cite>Knicks head coach, speaking after the game</cite></blockquote>',
				'<p>The win moved New York to 16-7 on the season and within a game of first place in the Eastern Conference. The team opens a four-game road trip on Friday, with stops in Miami, Atlanta, Charlotte and Washington.</p>',
				'<p><em>Game details in this sample article are fictional and for demonstration only.</em></p>'
			].join('')
		},
		{
			slug: 'brooklyn-bagel-shops-morning-ritual',
			section: 'food',
			title: 'Hand-Rolled and Kettle-Boiled: The Bagel Shops Keeping Brooklyn\u2019s Morning Ritual Alive',
			excerpt: 'As rents climb and chains expand, a handful of family-run bakeries from Bensonhurst to Greenpoint are still boiling bagels the old way \u2014 and lines are out the door by 7 a.m.',
			author: 'sofia-greenberg',
			date: '2026-12-01',
			image: 'assets/images/news/bagels.webp',
			alt: 'A wooden bin piled with sesame and everything bagels behind the counter of a Brooklyn bagel shop',
			caption: 'Fresh everything and sesame bagels at a family-run shop in Brooklyn. (Illustration for demo purposes.)',
			tags: ['Bagels', 'Brooklyn', 'Restaurants'],
			body: [
				'<p>At 4:30 on a recent weekday morning, the windows of a narrow bakery on a Brooklyn side street were already fogged with steam. Behind the counter, three bakers worked in near silence, rolling ropes of dough into rings and dropping them into a bubbling kettle.</p>',
				'<p>\u201cIf you skip the boil, it\u2019s just round bread,\u201d said the owner, whose grandfather opened the shop in 1962. \u201cPeople can taste the difference, even if they can\u2019t explain it.\u201d</p>',
				'<h3>The old way, by the numbers</h3>',
				'<p>Each batch rests overnight in the walk-in refrigerator for a slow, cold fermentation, then is boiled for about 45 seconds a side in water sweetened with barley malt before baking on burlap-covered boards. The shop sells roughly 3,000 bagels on a typical Saturday.</p>',
				'<blockquote><p>I\u2019ve lived in Seattle, Austin, Denver. Every time I come home, this is the first place I stop \u2014 before I even see my mother.</p><cite>A customer waiting in line on a Sunday morning</cite></blockquote>',
				'<p>Owners of several of the borough\u2019s older shops said rising rents, ingredient costs and competition from national chains have made the business harder than ever. Still, many say demand has never been higher, fueled in part by social media and visitors on food tours.</p>',
				'<p>The verdict from the line outside? Everything bagel, scallion cream cheese, lox optional \u2014 and never, ever toasted.</p>'
			].join('')
		},
		{
			slug: 'queens-waterfront-park-reopens',
			section: 'climate',
			title: 'Queens Waterfront Park Reopens After a Two-Year, $180 Million Flood-Resiliency Overhaul',
			excerpt: 'A raised promenade, a new seawall and 3 acres of salt-tolerant native plantings are designed to protect Long Island City from the kind of storm surge that flooded it during Hurricane Sandy.',
			author: 'tom-castellano',
			date: '2026-11-30',
			image: 'assets/images/news/waterfront.webp',
			alt: 'Families and cyclists on a riverside promenade with native plantings and the Manhattan skyline at sunset',
			caption: 'The reopened promenade along the East River, with the Midtown skyline across the water. (Illustration for demo purposes.)',
			tags: ['Climate', 'Parks', 'Long Island City'],
			body: [
				'<p>After two years behind construction fences, a beloved stretch of the Long Island City waterfront reopened on Sunday with a new look \u2014 and a new job: holding back the East River.</p>',
				'<p>The $180 million project raised the park\u2019s main promenade by about five feet, added a reinforced seawall and replaced lawns with three acres of salt-tolerant native grasses and shrubs designed to absorb stormwater.</p>',
				'<h3>Built for the next storm</h3>',
				'<p>City engineers said the redesign would protect the surrounding neighborhood from storm surges up to 16 feet above mean sea level, the height of the record surge recorded in Lower Manhattan during Hurricane Sandy in 2012.</p>',
				'<blockquote><p>Every resiliency project should be a park first. People should be able to enjoy it 364 days a year, and on the one day we need it, it does its job.</p><cite>Dr. Ana Whitfield, city climate resiliency office (fictional)</cite></blockquote>',
				'<p>The park also features a new kayak launch, a playground built on elevated terrain, and more than 200 new trees. Neighbors who gathered for Sunday\u2019s ribbon-cutting said the wait had been worth it.</p>',
				'<p>Similar projects are under way along the East Side of Manhattan, in Red Hook and on the South Shore of Staten Island as part of the city\u2019s long-term coastal protection plan.</p>'
			].join('')
		}
	]
};
